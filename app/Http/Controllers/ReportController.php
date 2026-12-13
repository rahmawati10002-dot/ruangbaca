<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\ReturnRecord;

class ReportController extends Controller
{
    // Menampilkan halaman laporan
    
public function index(Request $request)
{
    $request->validate([
        'tanggal_mulai' => 'nullable|date',
        'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
    ]);

    $tanggalMulai = $request->tanggal_mulai;
    $tanggalAkhir = $request->tanggal_akhir;

    // Laporan data buku
    $books = Book::orderBy('judul')->get();

    // Laporan data siswa
    $students = User::where('role', 'siswa')
        ->orderBy('name')
        ->get();

    // Laporan peminjaman
    $borrowingQuery = Borrowing::with([
        'student',
        'details.book'
    ]);

    if ($tanggalMulai && $tanggalAkhir) {
        $borrowingQuery->whereBetween('tanggal_pengajuan', [
            $tanggalMulai,
            $tanggalAkhir
        ]);
    }

    $borrowings = $borrowingQuery->latest()->get();

    // Laporan pengembalian
    $returnQuery = ReturnRecord::with([
        'borrowing.student',
        'details.borrowingDetail.book'
    ]);

    if ($tanggalMulai && $tanggalAkhir) {
        $returnQuery->whereBetween('tanggal_pengembalian', [
            $tanggalMulai,
            $tanggalAkhir
        ]);
    }

    $returns = $returnQuery->latest()->get();

    return view('admin.reports.index', compact(
        'books',
        'students',
        'borrowings',
        'returns',
        'tanggalMulai',
        'tanggalAkhir'
    ));
}


public function exportPdf(Request $request)
{
    $request->validate([
        'tanggal_mulai' => 'nullable|date',
        'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
    ]);

    $tanggalMulai = $request->tanggal_mulai;
    $tanggalAkhir = $request->tanggal_akhir;

    $books = Book::orderBy('judul')->get();

    $students = User::where('role', 'siswa')
        ->orderBy('name')
        ->get();

    $borrowingQuery = Borrowing::with(['student', 'details.book']);

    if ($tanggalMulai && $tanggalAkhir) {
        $borrowingQuery->whereBetween('tanggal_pengajuan', [
            $tanggalMulai,
            $tanggalAkhir
        ]);
    }

    $borrowings = $borrowingQuery->latest()->get();

    $returnQuery = ReturnRecord::with([
        'borrowing.student',
        'details.borrowingDetail.book'
    ]);

    if ($tanggalMulai && $tanggalAkhir) {
        $returnQuery->whereBetween('tanggal_pengembalian', [
            $tanggalMulai,
            $tanggalAkhir
        ]);
    }

    $returns = $returnQuery->latest()->get();

    $pdf = Pdf::loadView('admin.reports.pdf', compact(
        'books',
        'students',
        'borrowings',
        'returns',
        'tanggalMulai',
        'tanggalAkhir'
    ))->setPaper('a4', 'landscape');

    return $pdf->download('laporan-ruangbaca.pdf');
}

}
