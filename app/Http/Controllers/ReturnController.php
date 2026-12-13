<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\ReturnRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnController extends Controller
{
    // Menampilkan daftar pengembalian
    public function index()
    {
        $returns = ReturnRecord::with([
            'borrowing.student',
            'admin',
            'details.borrowingDetail.book'
        ])->latest()->get();

        return view('admin.returns.index', compact('returns'));
    }

    // Menampilkan transaksi yang masih dapat dikembalikan
    public function create()
    {
        $borrowings = Borrowing::with([
            'student',
            'details.book',
            'details.returnDetails'
        ])
        ->where('status', 'dipinjam')
        ->get()
        ->filter(function ($borrowing) {
            return $borrowing->details->contains(function ($detail) {
                return $detail->returnDetails->sum('jumlah_dikembalikan')
                    < $detail->jumlah;
            });
        });

        return view('admin.returns.create', compact('borrowings'));
    }

    // Menyimpan pengembalian
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_borrowing' => 'required|exists:borrowings,id_borrowing',
            'detail_ids' => 'required|array|min:1',
            'detail_ids.*' => 'required|distinct|exists:borrowing_details,id_detail',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
            'conditions' => 'required|array',
            'conditions.*' => 'required|in:baik,rusak,hilang',
            'catatan' => 'nullable|string',
        ]);

        if (
            count($validated['detail_ids']) !== count($validated['quantities']) ||
            count($validated['detail_ids']) !== count($validated['conditions'])
        ) {
            throw ValidationException::withMessages([
                'detail_ids' => 'Data pengembalian tidak sesuai.'
            ]);
        }

        $adminId = User::where('role', 'admin')->value('id_user');

        if (!$adminId) {
            throw ValidationException::withMessages([
                'id_borrowing' => 'Akun admin belum tersedia.'
            ]);
        }

        DB::transaction(function () use ($validated, $adminId) {

            $borrowing = Borrowing::where(
                'id_borrowing',
                $validated['id_borrowing']
            )->lockForUpdate()->firstOrFail();

            if ($borrowing->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'id_borrowing' => 'Transaksi ini tidak dapat dikembalikan.'
                ]);
            }

            $return = ReturnRecord::create([
                'id_borrowing' => $borrowing->id_borrowing,
                'id_admin' => $adminId,
                'tanggal_pengembalian' => now()->toDateString(),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['detail_ids'] as $index => $detailId) {

                $detail = $borrowing->details()
                    ->where('id_detail', $detailId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlahSebelumnya = $detail->returnDetails()
                    ->sum('jumlah_dikembalikan');

                $sisaPinjaman = $detail->jumlah - $jumlahSebelumnya;
                $jumlahKembali = $validated['quantities'][$index];
                $kondisi = $validated['conditions'][$index];

                if ($jumlahKembali > $sisaPinjaman) {
                    throw ValidationException::withMessages([
                        'quantities' => "Jumlah pengembalian buku {$detail->book->judul} melebihi sisa pinjaman."
                    ]);
                }

                $return->details()->create([
                    'id_detail' => $detail->id_detail,
                    'jumlah_dikembalikan' => $jumlahKembali,
                    'kondisi_buku' => $kondisi,
                ]);

                // Stok hanya bertambah jika buku baik
                if ($kondisi === 'baik') {
                    $detail->book()->increment(
                        'stok_tersedia',
                        $jumlahKembali
                    );
                }

                $totalKembali = $jumlahSebelumnya + $jumlahKembali;

                if ($totalKembali >= $detail->jumlah) {
                    $detail->update([
                        'status_item' => 'dikembalikan'
                    ]);
                }
            }

            // Periksa seluruh detail menggunakan data terbaru
            $semuaKembali = $borrowing->details()
                ->get()
                ->every(function ($detail) {
                    return $detail->returnDetails()
                        ->sum('jumlah_dikembalikan') >= $detail->jumlah;
                });

            // Selesaikan hanya jika semua buku sudah kembali
            if ($semuaKembali) {
                $borrowing->update(['status' => 'selesai']);
            }
        });

        return redirect()
            ->route('returns.index')
            ->with('success', 'Pengembalian buku berhasil disimpan.');
    }
}
