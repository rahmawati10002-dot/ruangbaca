
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - RuangBaca</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f7f6fc;
            color: #302b65;
        }

        header {
            background: white;
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #0000000a;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav a {
            text-decoration: none;
            color: #555;
            font-size: 13px;
        }

        .nav a.active {
            color: #6554b8;
            font-weight: 700;
        }

        .logout button {
            background: #302b65;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        main {
            max-width: 1200px;
            margin: auto;
            padding: 30px 25px;
        }

        .hero {
            background: linear-gradient(110deg, #302b65, #6554b8);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .hero p {
            font-size: 13px;
            color: #e6e2ff;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #302b650d;
        }

        .content-card h2 {
            font-size: 19px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #f5f3fc;
            color: #302b65;
        }

        td {
            color: #555;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        .status-dipinjam {
            background: #d1fae5;
            color: #065f46;
        }

        .status-selesai {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-terlambat {
            background: #f8d7da;
            color: #721c24;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
            font-size: 13px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            background: #f0eef9;
            color: #6554b8;
            padding: 10px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            header {
                padding: 15px;
            }

            .nav {
                gap: 10px;
            }

            main {
                padding: 20px 15px;
            }

            .content-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">📚 RuangBaca</div>

    <div class="nav">
        <a href="{{ route('siswa.books.index') }}">Katalog Buku</a>

        <a href="{{ route('siswa.borrowings.history') }}" class="active">
            Riwayat Peminjaman
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
</header>

<main>

    <section class="hero">
        <h1>Riwayat Peminjaman</h1>
        <p>
            Halo, {{ Auth::user()->name }}.
            Berikut informasi pengajuan dan peminjaman buku kamu.
        </p>
    </section>

    <section class="content-card">

        <h2>Daftar Riwayat Peminjaman</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Daftar Buku</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($borrowings as $borrowing)

                        <tr>
                            <td>
                                {{ $borrowings->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $borrowing->tanggal_pengajuan
                                    ? $borrowing->tanggal_pengajuan->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @foreach($borrowing->details as $detail)
                                    {{ $detail->book->judul ?? 'Buku tidak ditemukan' }}

                                    @if(!$loop->last)
                                        <br>
                                    @endif
                                @endforeach
                            </td>

                            <td>
                                @foreach($borrowing->details as $detail)
                                    {{ $detail->jumlah }}

                                    @if(!$loop->last)
                                        <br>
                                    @endif
                                @endforeach
                            </td>

                            <td>
                                {{ $borrowing->tanggal_jatuh_tempo
                                    ? $borrowing->tanggal_jatuh_tempo->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if(
                                    $borrowing->status == 'dipinjam' &&
                                    $borrowing->tanggal_jatuh_tempo &&
                                    $borrowing->tanggal_jatuh_tempo->lt(today())
                                )
                                    <span class="status status-terlambat">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="status status-{{ $borrowing->status }}">
                                        {{ ucfirst($borrowing->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Kamu belum memiliki riwayat peminjaman buku.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $borrowings->links() }}
        </div>

        <a href="{{ route('siswa.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </section>

</main>

</body>
</html>
