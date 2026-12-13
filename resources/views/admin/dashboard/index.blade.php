
@extends('layouts.admin')

@section('title', 'Dashboard Admin - RuangBaca')

@section('content')

<style>
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .dashboard-header h2 {
        margin-bottom: 8px;
        color: #302b65;
    }

    .dashboard-header p {
        color: #777;
        font-size: 14px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 20px;
    }

    .dashboard-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
        border: 1px solid #eeeaf8;
    }

    .dashboard-card p {
        color: #777;
        margin-bottom: 10px;
        font-size: 13px;
    }

    .dashboard-card h2 {
        margin: 0;
        font-size: 30px;
        color: #302b65;
    }

    .card-active {
        border-left: 4px solid #198754;
    }

    .card-pending {
        border-left: 4px solid #e9a23b;
    }

    .notification-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 20px;
    }

    .notification-card,
    .chart-card,
    .overdue-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .notification-card h3,
    .chart-card h3,
    .overdue-card h3 {
        margin-top: 0;
        color: #302b65;
        margin-bottom: 15px;
        font-size: 16px;
    }

    .warning-box {
        background: #fff3cd;
        color: #856404;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .danger-box {
        background: #f8d7da;
        color: #721c24;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .stock-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .stock-list li {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .stock-list li:last-child {
        border-bottom: none;
    }

    .stock-number {
        color: #dc3545;
        font-weight: bold;
        white-space: nowrap;
    }

    .empty-notification {
        color: #777;
        padding: 12px 0;
    }

    .chart-card {
        margin-bottom: 20px;
    }

    .chart-description {
        color: #888;
        font-size: 12px;
        margin-top: -8px;
        margin-bottom: 20px;
    }

    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    /* DAFTAR KETERLAMBATAN */
    .overdue-card {
        margin-bottom: 20px;
    }

    .overdue-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .overdue-badge {
        background: #fce8e8;
        color: #dc3545;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .overdue-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .overdue-table th {
        background: #f0eef9;
        color: #302b65;
        font-size: 12px;
        padding: 14px 12px;
        text-align: left;
    }

    .overdue-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #eee;
        color: #555;
        font-size: 13px;
    }

    .overdue-table tr:last-child td {
        border-bottom: none;
    }

    .late-days {
        color: #dc3545;
        font-weight: 700;
        white-space: nowrap;
    }

    .remaining-book {
        color: #b7791f;
        font-weight: 600;
    }

    .empty-overdue {
        text-align: center;
        padding: 30px 15px;
        color: #777;
    }

    .empty-overdue div {
        font-size: 32px;
        margin-bottom: 10px;
    }

    @media(max-width: 900px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .notification-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 550px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }

        .chart-container {
            height: 250px;
        }
    }
</style>

<!-- HEADER -->
<div class="dashboard-header">
    <div>
        <h2>Dashboard Admin</h2>
        <p>Selamat datang di Sistem Informasi Perpustakaan RuangBaca.</p>
    </div>

    <strong>Administrator</strong>
</div>

<!-- STATISTIK UTAMA -->
<div class="dashboard-cards">

    <div class="dashboard-card">
        <p>Total Buku</p>
        <h2>{{ $totalBuku }}</h2>
    </div>

    <div class="dashboard-card">
        <p>Total Siswa</p>
        <h2>{{ $totalSiswa }}</h2>
    </div>

    <div class="dashboard-card">
        <p>Total Peminjaman</p>
        <h2>{{ $totalPeminjaman }}</h2>
    </div>

    <div class="dashboard-card">
        <p>Total Pengembalian</p>
        <h2>{{ $totalPengembalian }}</h2>
    </div>

    <div class="dashboard-card card-active">
        <p>Peminjaman Aktif</p>
        <h2>{{ $peminjamanAktif }}</h2>
    </div>

    <div class="dashboard-card card-pending">
        <p>Menunggu Persetujuan</p>
        <h2>{{ $menungguPersetujuan }}</h2>
    </div>

</div>

<!-- GRAFIK PEMINJAMAN -->
<div class="chart-card">
    <h3>Grafik Peminjaman Buku</h3>

    <p class="chart-description">
        Jumlah transaksi peminjaman selama enam bulan terakhir.
    </p>

    <div class="chart-container">
        <canvas id="peminjamanChart"></canvas>
    </div>
</div>

<!-- NOTIFIKASI STOK BUKU -->
<div class="notification-grid">

    <div class="notification-card">
        <h3>Stok Buku Menipis</h3>

        @if($stokMenipis > 0)

            <div class="warning-box">
                Ada {{ $stokMenipis }} buku dengan stok tersedia 5 atau kurang.
            </div>

            <ul class="stock-list">
                @foreach($daftarStokMenipis as $book)
                    <li>
                        <span>{{ $book->judul }}</span>

                        <span class="stock-number">
                            {{ $book->stok_tersedia }} tersedia
                        </span>
                    </li>
                @endforeach
            </ul>

        @else

            <p class="empty-notification">
                Semua stok buku masih mencukupi.
            </p>

        @endif
    </div>

    <!-- RINGKASAN KETERLAMBATAN -->
    <div class="notification-card">
        <h3>Peminjaman Terlambat</h3>

        @if($totalTerlambat > 0)

            <div class="danger-box">
                Terdapat {{ $totalTerlambat }} transaksi peminjaman
                yang memiliki buku belum dikembalikan melewati
                tanggal jatuh tempo.
            </div>

            <p class="empty-notification">
                Lihat daftar detail keterlambatan di bawah.
            </p>

        @else

            <p class="empty-notification">
                Tidak ada peminjaman yang terlambat.
            </p>

        @endif
    </div>

</div>

<!-- DETAIL SISWA TERLAMBAT -->
<div class="overdue-card">

    <div class="overdue-header">
        <h3>Daftar Siswa Terlambat Mengembalikan Buku</h3>

        @if(count($daftarPeminjamanTerlambat) > 0)
            <span class="overdue-badge">
                {{ count($daftarPeminjamanTerlambat) }} buku terlambat
            </span>
        @endif
    </div>

    @if(count($daftarPeminjamanTerlambat) > 0)

        <div class="table-wrapper">

            <table class="overdue-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Jatuh Tempo</th>
                        <th>Sisa Buku</th>
                        <th>Keterlambatan</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($daftarPeminjamanTerlambat as $index => $item)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $item['nama_siswa'] }}</strong>
                            </td>

                            <td>{{ $item['judul_buku'] }}</td>

                            <td>
                                {{ $item['tanggal_jatuh_tempo'] }}
                            </td>

                            <td class="remaining-book">
                                {{ $item['sisa_buku'] }} buku
                            </td>

                            <td class="late-days">
                                {{ $item['hari_terlambat'] }} hari
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty-overdue">
            <div>✓</div>
            <strong>Tidak Ada Keterlambatan</strong>
            <p>Semua buku sudah dikembalikan tepat waktu atau belum melewati tanggal jatuh tempo.</p>
        </div>

    @endif

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartElement = document.getElementById('peminjamanChart');

    new Chart(chartElement, {
        type: 'bar',

        data: {
            labels: @json($labelBulan),

            datasets: [{
                label: 'Jumlah Peminjaman',
                data: @json($jumlahPeminjaman),
                backgroundColor: '#6554b8',
                borderRadius: 7,
                maxBarThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: 7,
                    ticks: {
                        precision: 0
                    }
                }
            }
        },

        plugins: [{
            id: 'angkaDiAtasBatang',

            afterDatasetsDraw(chart) {
                const ctx = chart.ctx;

                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    const meta = chart.getDatasetMeta(datasetIndex);

                    meta.data.forEach((bar, index) => {
                        const value = dataset.data[index];

                        ctx.save();
                        ctx.fillStyle = '#302b65';
                        ctx.font = 'bold 13px Arial';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'bottom';

                        ctx.fillText(value, bar.x, bar.y - 7);

                        ctx.restore();
                    });
                });
            }
        }]
    });
</script>
@endpush
