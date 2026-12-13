
@extends('layouts.admin')

@section('title', 'Data Peminjaman - RuangBaca')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .btn-add {
        background: #302b65;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .search-form input,
    .search-form select {
        padding: 10px;
        border: 1px solid #d5d2e5;
        border-radius: 6px;
        font-size: 14px;
    }

    .search-form input {
        flex: 1;
        min-width: 200px;
    }

    .btn-search {
        background: #6554b8;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-reset {
        background: #eee;
        color: #302b65;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .status-menunggu {
        background: #fff3cd;
        color: #856404;
    }

    .status-disetujui {
        background: #cce5ff;
        color: #004085;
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

    .pagination-info {
        color: #666;
        font-size: 13px;
        margin-top: 15px;
    }

    .pagination-wrapper {
        margin-top: 15px;
    }

    .empty-data {
        text-align: center;
        padding: 20px;
        color: #777;
    }

    .action-form {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 130px;
    }

    .action-form label {
        font-size: 11px;
        color: #555;
    }

    .action-form input {
        width: 100%;
        padding: 7px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 11px;
    }

    .btn-approve,
    .btn-reject {
        width: 100%;
        padding: 8px;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        font-size: 12px;
    }

    .btn-approve {
        background: #198754;
    }

    .btn-reject {
        background: #dc3545;
    }

    .btn-approve:hover {
        background: #146c43;
    }

    .btn-reject:hover {
        background: #bb2d3b;
    }

    .action-done {
        color: #999;
        font-size: 12px;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
    }
</style>

<div class="content-card">

    <div class="page-header">
        <h2>Data Peminjaman</h2>

        <a href="{{ route('borrowings.create') }}" class="btn-add">
            + Tambah Peminjaman
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <ul style="margin-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pencarian dan Filter --}}
    <form action="{{ route('borrowings.index') }}"
          method="GET"
          class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Cari nama siswa atau judul buku..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">Semua Status</option>

            <option value="menunggu"
                {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option value="disetujui"
                {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                Disetujui
            </option>

            <option value="ditolak"
                {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>

            <option value="dipinjam"
                {{ request('status') == 'dipinjam' ? 'selected' : '' }}>
                Dipinjam
            </option>

            <option value="selesai"
                {{ request('status') == 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>

            <option value="terlambat"
                {{ request('status') == 'terlambat' ? 'selected' : '' }}>
                Terlambat
            </option>
        </select>

        <button type="submit" class="btn-search">
            Cari
        </button>

        <a href="{{ route('borrowings.index') }}" class="btn-reset">
            Reset
        </a>

    </form>

    {{-- Tabel Peminjaman --}}
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Jatuh Tempo</th>
                    <th>Daftar Buku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrowings as $borrowing)

                    <tr>
                        <td>
                            {{ $borrowings->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $borrowing->student->name ?? '-' }}
                        </td>

                        <td>
                            {{ $borrowing->tanggal_pengajuan
                                ? $borrowing->tanggal_pengajuan->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $borrowing->tanggal_jatuh_tempo
                                ? $borrowing->tanggal_jatuh_tempo->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            @foreach($borrowing->details as $detail)

                                {{ $detail->book->judul ?? 'Buku tidak ditemukan' }}
                                ({{ $detail->jumlah }})

                                @if(!$loop->last)
                                    <br>
                                @endif

                            @endforeach
                        </td>

                        {{-- Status --}}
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

                        {{-- Aksi --}}
                        <td>
                            @if($borrowing->status == 'menunggu')

                                <div class="action-form">

                                    {{-- Form Persetujuan --}}
                                    <form
                                        action="{{ route('borrowings.approve', $borrowing->id_borrowing) }}"
                                        method="POST">

                                        @csrf

                                        <label>
                                            Tanggal Jatuh Tempo
                                        </label>

                                        <input
                                            type="date"
                                            name="tanggal_jatuh_tempo"
                                            min="{{ today()->format('Y-m-d') }}"
                                            required
                                        >

                                        <button
                                            type="submit"
                                            class="btn-approve"
                                            onclick="return confirm('Setujui pengajuan peminjaman ini?')">

                                            Setujui

                                        </button>
                                    </form>

                                    {{-- Form Penolakan --}}
                                    <form
                                        action="{{ route('borrowings.reject', $borrowing->id_borrowing) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn-reject">

                                            Tolak

                                        </button>
                                    </form>

                                </div>

                            @else

                                <span class="action-done">
                                    -

                                </span>

                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-data">

                            @if(request('search') || request('status'))
                                Data peminjaman tidak ditemukan.
                            @else
                                Belum ada data peminjaman.
                            @endif

                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Informasi Pagination --}}
    <div class="pagination-info">

        Menampilkan {{ $borrowings->firstItem() ?? 0 }}
        sampai {{ $borrowings->lastItem() ?? 0 }}
        dari {{ $borrowings->total() }} transaksi.

    </div>

    {{-- Pagination --}}
    <div class="pagination-wrapper">
        {{ $borrowings->links() }}
    </div>

</div>

@endsection
