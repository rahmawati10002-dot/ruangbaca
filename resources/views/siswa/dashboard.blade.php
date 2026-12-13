
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - RuangBaca</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f6f5fb;
            color: #302b65;
        }

        /* HEADER */
        header {
            background: #302b65;
            color: white;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(48,43,101,0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand h2 {
            font-size: 23px;
            font-weight: 700;
        }

        .brand-icon {
            font-size: 25px;
        }

        /* PROFILE */
        .profile-dropdown {
            position: relative;
        }

        .profile-button {
            display: flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            padding: 7px 10px;
            border-radius: 10px;
        }

        .profile-button:hover {
            background: rgba(255,255,255,0.12);
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #eeeafd;
            color: #302b65;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .profile-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 48px;
            width: 200px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.13);
            overflow: hidden;
            z-index: 100;
        }

        .profile-dropdown:hover .dropdown-content,
        .profile-dropdown:focus-within .dropdown-content {
            display: block;
        }

        .dropdown-name {
            padding: 15px;
            color: #302b65;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            padding: 12px 15px;
            text-align: left;
            text-decoration: none;
            color: #555;
            background: white;
            border: none;
            font-size: 13px;
            cursor: pointer;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: #f3f0ff;
            color: #6554b8;
        }

        .dropdown-content .logout-button {
            color: #dc3545;
            border-top: 1px solid #eee;
        }

        /* MAIN */
        main {
            max-width: 1300px;
            margin: auto;
            padding: 35px 7%;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #302b65, #6554b8);
            padding: 38px;
            border-radius: 18px;
            color: white;
            box-shadow: 0 8px 22px rgba(48,43,101,0.15);
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "📚";
            position: absolute;
            right: 55px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 85px;
            opacity: 0.18;
        }

        .welcome h1 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #eeeaff;
            line-height: 1.8;
            font-size: 14px;
            max-width: 600px;
        }

        .welcome-label {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 15px;
        }

        /* MENU */
        .menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .menu-link {
            text-decoration: none;
            color: inherit;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #eeeaf8;
            height: 100%;
            transition: 0.25s;
            box-shadow: 0 4px 15px rgba(48,43,101,0.04);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 25px rgba(48,43,101,0.10);
            border-color: #c9c0f0;
        }

        .menu-icon {
            width: 48px;
            height: 48px;
            background: #f0edff;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 17px;
        }

        .menu-card h3 {
            color: #302b65;
            margin-bottom: 9px;
            font-size: 16px;
        }

        .menu-card p {
            color: #85819a;
            font-size: 12px;
            line-height: 1.8;
        }

        .menu-arrow {
            display: inline-block;
            margin-top: 15px;
            color: #6554b8;
            font-size: 12px;
            font-weight: 600;
        }

        /* NOTIFICATION */
        .notification-section {
            margin-top: 35px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            color: #302b65;
            font-size: 20px;
        }

        .section-heading span {
            color: #9994ae;
            font-size: 12px;
        }

        .notification {
            background: white;
            padding: 19px 22px;
            border-radius: 13px;
            margin-bottom: 13px;
            border-left: 5px solid #6554b8;
            box-shadow: 0 3px 13px rgba(48,43,101,0.04);
        }

        .notification.approved {
            border-left-color: #198754;
        }

        .notification.rejected {
            border-left-color: #dc3545;
        }

        .notification h3 {
            font-size: 14px;
            margin-bottom: 7px;
            color: #302b65;
        }

        .notification p {
            font-size: 12px;
            color: #77738b;
            line-height: 1.8;
        }

        .notification small {
            display: block;
            color: #aaa6b8;
            font-size: 11px;
            margin-top: 9px;
        }

        .no-notification {
            background: white;
            padding: 30px 20px;
            border-radius: 13px;
            color: #88849c;
            font-size: 13px;
            text-align: center;
            box-shadow: 0 3px 13px rgba(48,43,101,0.04);
        }

        .no-notification div {
            font-size: 30px;
            margin-bottom: 10px;
        }


/* PENGINGAT JATUH TEMPO */
.notification.reminder {
    border-left-color: #e9a23b;
    background: #fffaf0;
}

.notification.overdue {
    border-left-color: #dc3545;
    background: #fff5f5;
}

.notification.reminder h3 {
    color: #b7791f;
}

.notification.overdue h3 {
    color: #dc3545;
}

.notification .due-info {
    margin-top: 8px;
    font-weight: 600;
}


        /* FOOTER */
        footer {
            text-align: center;
            padding: 22px 15px;
            color: #9994ae;
            font-size: 11px;
            margin-top: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .menu {
                grid-template-columns: repeat(2, 1fr);
            }

            .welcome::after {
                right: 25px;
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 15px 5%;
            }

            .brand h2 {
                font-size: 19px;
            }

            .profile-button {
                gap: 6px;
                font-size: 12px;
            }

            main {
                padding: 25px 5%;
            }

            .welcome {
                padding: 27px 23px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .welcome p {
                font-size: 12px;
            }

            .welcome::after {
                display: none;
            }

            .menu {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .menu-card {
                padding: 22px;
            }

            .section-heading h2 {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">
        <span class="brand-icon">📚</span>
        <h2>RuangBaca</h2>
    </div>

    <div class="profile-dropdown">
        <button type="button" class="profile-button">
            <span class="profile-icon">
                @if(auth()->user()->foto_profil)
                    <img
                        src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                        alt="Foto Profil"
                    >
                @else
                    👤
                @endif
            </span>

            <span>{{ auth()->user()->name }}</span>
            <span>▼</span>
        </button>

        <div class="dropdown-content">
            <div class="dropdown-name">
                {{ auth()->user()->name }}
            </div>

            <a href="{{ route('siswa.profile.index') }}">
                👤 Profil Saya
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Logout
                </button>
            </form>
        </div>
    </div>
</header>

<main>

    <!-- SAMBUTAN -->
    <section class="welcome">
        <span class="welcome-label">DASHBOARD SISWA</span>

        <h1>Halo, {{ auth()->user()->name }}! 👋</h1>

        <p>
            Selamat datang di RuangBaca.
            Temukan berbagai koleksi buku menarik dan nikmati
            kemudahan layanan perpustakaan digital sekolah.
        </p>
    </section>

    <!-- MENU UTAMA -->
    <section class="menu">

        <a href="{{ route('siswa.books.index') }}" class="menu-link">
            <div class="menu-card">
                <div class="menu-icon">📚</div>

                <h3>Katalog Buku</h3>

                <p>
                    Jelajahi berbagai koleksi buku yang tersedia
                    di perpustakaan sekolah.
                </p>

                <span class="menu-arrow">Lihat katalog →</span>
            </div>
        </a>

        <a href="{{ route('siswa.books.index') }}" class="menu-link">
            <div class="menu-card">
                <div class="menu-icon">📝</div>

                <h3>Peminjaman Buku</h3>

                <p>
                    Pilih buku favorit dan ajukan peminjaman
                    melalui sistem RuangBaca.
                </p>

                <span class="menu-arrow">Ajukan peminjaman →</span>
            </div>
        </a>

        <a href="{{ route('siswa.borrowings.history') }}" class="menu-link">
            <div class="menu-card">
                <div class="menu-icon">📋</div>

                <h3>Riwayat Peminjaman</h3>

                <p>
                    Lihat status pengajuan dan riwayat
                    peminjaman buku kamu.
                </p>

                <span class="menu-arrow">Lihat riwayat →</span>
            </div>
        </a>

    </section>

    <!-- NOTIFIKASI -->
    <section class="notification-section">

        <div class="section-heading">
            <h2>Notifikasi Peminjaman</h2>
            <span>Informasi terbaru</span>
        </div>


{{-- PENGINGAT H-1 DAN KETERLAMBATAN --}}
@foreach($dueNotifications as $due)

    @if($due['jenis'] == 'pengingat')

        <div class="notification reminder">
            <h3>🔔 Pengingat Pengembalian Buku</h3>

            <p>
                Buku <strong>{{ $due['judul'] }}</strong>
                harus dikembalikan besok.
            </p>

            <p>
                Jumlah yang belum dikembalikan:
                <strong>{{ $due['sisa_buku'] }} buku</strong>
            </p>

            <p class="due-info">
                Tanggal jatuh tempo:
                {{ $due['tanggal_jatuh_tempo'] }}
            </p>
        </div>

    @elseif($due['jenis'] == 'terlambat')

        <div class="notification overdue">
            <h3>⚠️ Peringatan Keterlambatan</h3>

            <p>
                Buku <strong>{{ $due['judul'] }}</strong>
                belum dikembalikan melewati tanggal jatuh tempo.
            </p>

            <p>
                Jumlah yang belum dikembalikan:
                <strong>{{ $due['sisa_buku'] }} buku</strong>
            </p>

            <p class="due-info">
                Terlambat {{ $due['hari_terlambat'] }} hari.
            </p>
        </div>

    @endif

@endforeach


        @forelse($notifications as $notification)

            @foreach($notification->details as $detail)

                <div class="notification {{ $notification->status == 'dipinjam' ? 'approved' : 'rejected' }}">

                    @if($notification->status == 'dipinjam')

                        <h3>✓ Pengajuan Peminjaman Disetujui</h3>

                        <p>
                            Pengajuan buku
                            <strong>{{ $detail->book->judul ?? '-' }}</strong>
                            sebanyak {{ $detail->jumlah }} eksemplar
                            telah disetujui Admin.
                        </p>

                    @else

                        <h3>✕ Pengajuan Peminjaman Ditolak</h3>

                        <p>
                            Pengajuan buku
                            <strong>{{ $detail->book->judul ?? '-' }}</strong>
                            sebanyak {{ $detail->jumlah }} eksemplar
                            ditolak Admin.
                        </p>

                    @endif

                    <small>
                        Diproses:
                        {{ $notification->tanggal_diproses
                            ? $notification->tanggal_diproses->format('d-m-Y')
                            : '-' }}
                    </small>

                </div>

            @endforeach

        @empty

            <div class="no-notification">
                <div>🔔</div>
                Belum ada notifikasi peminjaman.
            </div>

        @endforelse

    </section>

</main>

<footer>
    © {{ date('Y') }} RuangBaca - Sistem Informasi Perpustakaan Sekolah
</footer>

</body>
</html>
