
@extends('layouts.admin')

@section('content')
<div class="content-card">
    <h2>Laporan Perpustakaan</h2>
    <p>Rekapitulasi data dan aktivitas perpustakaan RuangBaca.</p>


{{-- Filter Periode Laporan --}}
<form action="{{ route('reports.index') }}" method="GET"
      style="background: #f8f7fc; padding: 18px; border-radius: 8px; margin-top: 20px; margin-bottom: 25px;">

    <h3 style="margin-top: 0;">Filter Periode Laporan</h3>

    <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">

        <div>
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai"
                   value="{{ $tanggalMulai ?? '' }}"
                   style="display: block; padding: 9px; margin-top: 6px;">
        </div>

        <div>
            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir"
                   value="{{ $tanggalAkhir ?? '' }}"
                   style="display: block; padding: 9px; margin-top: 6px;">
        </div>

        <button type="submit"
                style="background: #302b65; color: white; padding: 10px 18px; border: none; border-radius: 5px; cursor: pointer;">
            Tampilkan Laporan
        </button>

        <a href="{{ route('reports.index') }}"
           style="background: #64748b; color: white; padding: 10px 18px; border-radius: 5px; text-decoration: none;">
            Reset
        </a>

    </div>
</form>

{{-- Tombol Cetak PDF --}}
<div style="margin-bottom: 25px;">
    <a href="{{ route('reports.exportPdf', request()->query()) }}"
       style="background: #dc2626; color: white; padding: 10px 18px; border-radius: 5px; text-decoration: none;">
        Cetak Laporan PDF
    </a>
</div>

    {{-- Laporan Data Buku --}}
    <h3 style="margin-top: 25px;">1. Laporan Data Buku</h3>
    <div style="overflow-x: auto;">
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
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->penulis }}</td>
                        <td>{{ $book->kategori }}</td>
                        <td>{{ $book->stok_total }}</td>
                        <td>{{ $book->stok_tersedia }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Laporan Data Siswa --}}
    <h3 style="margin-top: 35px;">2. Laporan Data Siswa</h3>
    <div style="overflow-x: auto;">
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
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->nis }}</td>
                        <td>{{ $student->email }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Laporan Peminjaman --}}
    <h3 style="margin-top: 35px;">3. Laporan Peminjaman</h3>
    <div style="overflow-x: auto;">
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
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $borrowing->student->name ?? '-' }}</td>
                        <td>{{ $borrowing->tanggal_pengajuan->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}</td>
                        <td>
                            @foreach($borrowing->details as $detail)
                                {{ $detail->book->judul ?? '-' }} ({{ $detail->jumlah }})
                                @if(!$loop->last)<br>@endif
                            @endforeach
                        </td>
                        <td>{{ ucfirst($borrowing->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Laporan Pengembalian --}}
    <h3 style="margin-top: 35px;">4. Laporan Pengembalian</h3>
    <div style="overflow-x: auto;">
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
                        <td>{{ $loop->iteration }}</td>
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
                    <tr><td colspan="5" style="text-align:center;">Belum ada data pengembalian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
