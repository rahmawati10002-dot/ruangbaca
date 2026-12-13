<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    // 1. Menampilkan daftar peminjaman Admin
    public function index(Request $request)
    {
        $query = Borrowing::with([
            'student',
            'details.book'
        ]);

        // Pencarian nama siswa atau judul buku
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('student', function ($student) use ($search) {
                    $student->where('name', 'like', "%{$search}%");
                })->orWhereHas('details.book', function ($book) use ($search) {
                    $book->where('judul', 'like', "%{$search}%");
                });
            });
        }

        // Filter status peminjaman
        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where('status', 'dipinjam')
                    ->whereDate('tanggal_jatuh_tempo', '<', today());
            } else {
                $query->where('status', $request->status);
            }
        }

        $borrowings = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    // 2. Form tambah peminjaman oleh Admin
    public function create()
    {
        $students = User::where('role', 'siswa')
            ->orderBy('name')
            ->get();

        $books = Book::where('stok_tersedia', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('admin.borrowings.create', compact(
            'students',
            'books'
        ));
    }

    // 3. Menyimpan transaksi peminjaman langsung oleh Admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string',

            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'required|distinct|exists:books,id_book',

            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        if (
            count($validated['book_ids']) !==
            count($validated['quantities'])
        ) {
            throw ValidationException::withMessages([
                'book_ids' => 'Jumlah buku dan jumlah eksemplar tidak sesuai.'
            ]);
        }

        DB::transaction(function () use ($validated) {

            $borrowing = Borrowing::create([
                'id_user' => $validated['id_user'],
                'id_admin' => Auth::id(),
                'tanggal_pengajuan' => today(),
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'tanggal_diproses' => today(),
                'status' => 'dipinjam',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['book_ids'] as $index => $bookId) {

                $book = Book::where('id_book', $bookId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = $validated['quantities'][$index];

                if ($book->stok_tersedia < $jumlah) {
                    throw ValidationException::withMessages([
                        'book_ids' => "Stok buku {$book->judul} tidak mencukupi."
                    ]);
                }

                $book->decrement('stok_tersedia', $jumlah);

                $borrowing->details()->create([
                    'id_book' => $book->id_book,
                    'jumlah' => $jumlah,
                    'status_item' => 'dipinjam',
                ]);
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }

    // 4. Menyimpan pengajuan peminjaman dari Siswa
    public function studentStore(Request $request)
    {
        $validated = $request->validate([
            'id_book' => 'required|exists:books,id_book',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            $book = Book::where('id_book', $validated['id_book'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok_tersedia < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok buku {$book->judul} tidak mencukupi."
                ]);
            }

            $borrowing = Borrowing::create([
                'id_user' => Auth::id(),
                'id_admin' => null,
                'tanggal_pengajuan' => today(),
                'tanggal_diproses' => null,
                'tanggal_jatuh_tempo' => null,
                'status' => 'menunggu',
                'catatan' => null,
            ]);

            $borrowing->details()->create([
                'id_book' => $book->id_book,
                'jumlah' => $validated['jumlah'],
                'status_item' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('siswa.books.index')
            ->with(
                'success',
                'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan Admin.'
            );
    }

    // 5. Menyetujui pengajuan peminjaman Siswa
    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($validated, $id) {

            $borrowing = Borrowing::where('id_borrowing', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses sebelumnya.'
                ]);
            }

            $details = $borrowing->details;

            // Periksa stok seluruh buku terlebih dahulu
            foreach ($details as $detail) {

                $book = Book::where('id_book', $detail->id_book)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($book->stok_tersedia < $detail->jumlah) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok buku {$book->judul} tidak mencukupi untuk menyetujui pengajuan."
                    ]);
                }
            }

            // Kurangi stok setelah pemeriksaan berhasil
            foreach ($details as $detail) {

                $book = Book::where('id_book', $detail->id_book)
                    ->lockForUpdate()
                    ->firstOrFail();

                $book->decrement('stok_tersedia', $detail->jumlah);

                $detail->update([
                    'status_item' => 'dipinjam',
                ]);
            }

            // Perbarui transaksi peminjaman
            $borrowing->update([
                'id_admin' => Auth::id(),
                'tanggal_diproses' => today(),
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
            ]);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    // 6. Menolak pengajuan peminjaman Siswa
    public function reject($id)
    {
        DB::transaction(function () use ($id) {

            $borrowing = Borrowing::where('id_borrowing', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses sebelumnya.'
                ]);
            }

            $borrowing->update([
                'id_admin' => Auth::id(),
                'tanggal_diproses' => today(),
                'status' => 'ditolak',
            ]);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }

    // 7. Menampilkan riwayat peminjaman Siswa
    public function studentHistory()
    {
        $borrowings = Borrowing::with([
            'details.book'
        ])
            ->where('id_user', Auth::id())
            ->latest()
            ->paginate(10);

        return view('siswa.borrowings.history', compact('borrowings'));
    }
}
