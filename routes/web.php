
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StudentBookController;
use App\Models\Borrowing;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;

// ========================================
// HALAMAN UTAMA
// ========================================

Route::get('/', function () {
    return redirect()->route('login');
});

// ========================================
// LOGIN DAN PENDAFTARAN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.process');
});

// ========================================
// LOGOUT
// ========================================

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ========================================
// HALAMAN ADMIN
// ========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('books', BookController::class);

    Route::resource('students', StudentController::class);

    Route::post('/students/{student}/reset-password', [StudentController::class, 'resetPassword'])
        ->name('students.resetPassword');

    Route::resource('borrowings', BorrowingController::class)
        ->only(['index', 'create', 'store']);

    Route::post('/borrowings/{id}/approve', [BorrowingController::class, 'approve'])
        ->name('borrowings.approve');

    Route::post('/borrowings/{id}/reject', [BorrowingController::class, 'reject'])
        ->name('borrowings.reject');

    Route::resource('returns', ReturnController::class)
        ->only(['index', 'create', 'store']);

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])
        ->name('reports.exportPdf');
});

// ========================================
// HALAMAN SISWA
// ========================================

Route::middleware(['auth', 'role:siswa'])->group(function () {

    // DASHBOARD SISWA
    Route::get('/siswa/dashboard', function () {

        // 1. Notifikasi persetujuan dan penolakan
        $notifications = Borrowing::with('details.book')
            ->where('id_user', Auth::id())
            ->whereIn('status', ['dipinjam', 'ditolak'])
            ->whereNotNull('tanggal_diproses')
            ->latest('tanggal_diproses')
            ->take(5)
            ->get();

        // 2. Mengambil peminjaman yang masih aktif
        $activeBorrowings = Borrowing::with([
            'details.book',
            'details.returnDetails'
        ])
            ->where('id_user', Auth::id())
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_jatuh_tempo')
            ->get();

        // 3. Menyiapkan notifikasi H-1 dan keterlambatan
        $dueNotifications = [];

        foreach ($activeBorrowings as $borrowing) {

            $tanggalJatuhTempo = $borrowing->tanggal_jatuh_tempo;

            foreach ($borrowing->details as $detail) {

                // Menghitung jumlah buku yang sudah dikembalikan
                $jumlahDikembalikan = $detail->returnDetails
                    ->sum('jumlah_dikembalikan');

                // Menghitung sisa buku yang belum dikembalikan
                $sisaBuku = max(
                    0,
                    $detail->jumlah - $jumlahDikembalikan
                );

                // Jika seluruh buku sudah dikembalikan
                if ($sisaBuku <= 0) {
                    continue;
                }

                // Pengingat satu hari sebelum jatuh tempo
                if ($tanggalJatuhTempo->isTomorrow()) {

                    $jenisNotifikasi = 'pengingat';

                }

                // Peringatan setelah melewati jatuh tempo
                elseif ($tanggalJatuhTempo->lt(today())) {

                    $jenisNotifikasi = 'terlambat';

                } else {

                    continue;

                }

                // Menyimpan informasi notifikasi
                $dueNotifications[] = [
                    'jenis' => $jenisNotifikasi,
                    'judul' => $detail->book->judul ?? 'Buku tidak diketahui',
                    'tanggal_jatuh_tempo' => $tanggalJatuhTempo->format('d-m-Y'),
                    'sisa_buku' => $sisaBuku,

                    'hari_terlambat' => $jenisNotifikasi === 'terlambat'
                        ? (int) $tanggalJatuhTempo->diffInDays(today())
                        : 0,
                ];
            }
        }

        return view('siswa.dashboard', compact(
            'notifications',
            'activeBorrowings',
            'dueNotifications'
        ));

    })->name('siswa.dashboard');

    // KATALOG BUKU
    Route::get('/siswa/katalog-buku', [StudentBookController::class, 'index'])
        ->name('siswa.books.index');

    Route::get('/siswa/katalog-buku/{book}', [StudentBookController::class, 'show'])
        ->name('siswa.books.show');

    // PEMINJAMAN BUKU
    Route::post('/siswa/peminjaman', [BorrowingController::class, 'studentStore'])
        ->name('siswa.borrowings.store');

    // RIWAYAT PEMINJAMAN
    Route::get('/siswa/riwayat-peminjaman', [BorrowingController::class, 'studentHistory'])
        ->name('siswa.borrowings.history');

    // PROFIL SISWA
    Route::get('/siswa/profil', [ProfileController::class, 'index'])
        ->name('siswa.profile.index');

    Route::put('/siswa/profil', [ProfileController::class, 'update'])
        ->name('siswa.profile.update');

    Route::put('/siswa/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('siswa.profile.password');
});
