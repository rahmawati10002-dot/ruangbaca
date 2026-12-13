
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Perpustakaan RuangBaca</title>

    <style>
        @page {
            margin: 30px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #302b65;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
        }

        h3 {
            color: #302b65;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #302b65;
            color: white;
        }

        .center {
            text-align: center;
        }

        .returns-section {
            page-break-before: always;
        }

        .returns-section h3 {
            margin-top: 0;
        }

        tr {
            page-break-inside: avoid;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h1>LAPORAN PERPUSTAKAAN RUANGBACA</h1>

    <div class="subtitle">
        Rekapitulasi Data dan Aktivitas Perpustakaan
        <br>
        Periode:
        {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') : 'Semua Tanggal' }}
        -
        {{ $tanggalAkhir ? \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y') : 'Semua Tanggal' }}
    </div>

    <h3>1. Laporan Data Buku</h3>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Stok Total</th>
                <th>Stok Tersedia</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->kategori }}</td>
                    <td class="center">{{ $book->stok_total }}</td>
                    <td class="center">{{ $book->stok_tersedia }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Laporan Data Siswa</h3>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center">Belum ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>3. Laporan Peminjaman</h3>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Siswa</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Daftar Buku</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $borrowing->student->name ?? '-' }}</td>
                    <td>{{ $borrowing->tanggal_pengajuan->format('d-m-Y') }}</td>
                    <td>{{ $borrowing->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}</td>
                    <td>
                        @foreach($borrowing->details as $detail)
                            {{ $detail->book->judul ?? '-' }}
                            ({{ $detail->jumlah }})
                            @if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td>{{ ucfirst($borrowing->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Laporan Pengembalian dimulai pada halaman baru -->
    <div class="returns-section">

        <h3>4. Laporan Pengembalian</h3>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal Kembali</th>
                    <th>Daftar Buku</th>
                    <th>Kondisi Buku</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $return)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ $return->borrowing->student->name ?? '-' }}</td>
                        <td>{{ $return->tanggal_pengembalian->format('d-m-Y') }}</td>
                        <td>
                            @foreach($return->details as $detail)
                                {{ $detail->borrowingDetail->book->judul ?? '-' }}
                                ({{ $detail->jumlah_dikembalikan }})
                                @if(!$loop->last)<br>@endif
                            @endforeach
                        </td>
                        <td>
                            @foreach($return->details as $detail)
                                {{ ucfirst($detail->kondisi_buku) }}
                                @if(!$loop->last)<br>@endif
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="center">Belum ada data pengembalian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
        <br>
        Sistem Informasi Perpustakaan RuangBaca
    </div>

</body>
</html>
