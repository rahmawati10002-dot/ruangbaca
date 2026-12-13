<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\ReturnRecord;

class DashboardController extends Controller
{
    public function index()
    {
        // ========================================
        // STATISTIK UTAMA
        // ========================================

        $totalBuku = Book::count();

        $totalSiswa = User::where('role', 'siswa')->count();

        $totalPeminjaman = Borrowing::count();

        $totalPengembalian = ReturnRecord::count();

        // ========================================
        // STATISTIK TAMBAHAN
        // ========================================

        $peminjamanAktif = Borrowing::where('status', 'dipinjam')->count();

        $menungguPersetujuan = Borrowing::where('status', 'menunggu')->count();

        // ========================================
        // NOTIFIKASI STOK BUKU MENIPIS
        // ========================================

        $stokMenipis = Book::where('stok_tersedia', '<=', 5)->count();

        $daftarStokMenipis = Book::where('stok_tersedia', '<=', 5)
            ->orderBy('stok_tersedia')
            ->get();

        // ========================================
        // DAFTAR PEMINJAMAN TERLAMBAT
        // ========================================

        $peminjamanTerlambat = Borrowing::with([
            'student',
            'details.book',
            'details.returnDetails'
        ])
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_jatuh_tempo')
            ->whereDate('tanggal_jatuh_tempo', '<', today())
            ->get();

        $daftarPeminjamanTerlambat = [];

        foreach ($peminjamanTerlambat as $borrowing) {

            foreach ($borrowing->details as $detail) {

                // Jumlah buku yang sudah dikembalikan
                $jumlahDikembalikan = $detail->returnDetails
                    ->sum('jumlah_dikembalikan');

                // Sisa buku yang belum dikembalikan
                $sisaBuku = max(
                    0,
                    $detail->jumlah - $jumlahDikembalikan
                );

                // Lewati jika seluruh buku sudah dikembalikan
                if ($sisaBuku <= 0) {
                    continue;
                }

                $tanggalJatuhTempo = $borrowing->tanggal_jatuh_tempo;

                $daftarPeminjamanTerlambat[] = [
                    'nama_siswa' => $borrowing->student->name ?? 'Siswa tidak diketahui',

                    'judul_buku' => $detail->book->judul ?? 'Buku tidak diketahui',

                    'tanggal_jatuh_tempo' => $tanggalJatuhTempo->format('d-m-Y'),

                    'sisa_buku' => $sisaBuku,

                    'hari_terlambat' => (int) $tanggalJatuhTempo->diffInDays(today()),
                ];
            }
        }

        // Menghitung jumlah transaksi terlambat
        $totalTerlambat = $peminjamanTerlambat
            ->filter(function ($borrowing) {

                return $borrowing->details->contains(function ($detail) {

                    $jumlahDikembalikan = $detail->returnDetails
                        ->sum('jumlah_dikembalikan');

                    return $detail->jumlah > $jumlahDikembalikan;
                });

            })
            ->count();

        // ========================================
        // GRAFIK PEMINJAMAN 6 BULAN TERAKHIR
        // ========================================

        $dataPeminjaman = Borrowing::selectRaw(
            'MONTH(created_at) as bulan, COUNT(*) as total'
        )
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $labelBulan = [];

        $jumlahPeminjaman = [];

        for ($i = 5; $i >= 0; $i--) {

            $tanggal = now()->subMonths($i);

            $bulan = $tanggal->month;

            $labelBulan[] = $tanggal->translatedFormat('M');

            $jumlahPeminjaman[] = $dataPeminjaman[$bulan]->total ?? 0;
        }

        // ========================================
        // TAMPILAN DASHBOARD ADMIN
        // ========================================

        return view('admin.dashboard.index', compact(
            'totalBuku',
            'totalSiswa',
            'totalPeminjaman',
            'totalPengembalian',
            'peminjamanAktif',
            'menungguPersetujuan',
            'stokMenipis',
            'daftarStokMenipis',
            'totalTerlambat',
            'daftarPeminjamanTerlambat',
            'labelBulan',
            'jumlahPeminjaman'
        ));
    }
}
