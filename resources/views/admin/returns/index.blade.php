
@extends('layouts.admin')

@section('content')
<div class="content-card">
    <div style="margin-bottom: 20px;">
        <h2>Data Pengembalian</h2>
        <a href="{{ route('returns.create') }}"
           style="display: inline-block; background: #302b65; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none;">
            + Tambah Pengembalian
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Daftar Buku</th>
                    <th>Kondisi Buku</th>
                    <th>Catatan</th>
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
                                {{ $detail->borrowingDetail->book->judul ?? 'Buku tidak ditemukan' }}
                                ({{ $detail->jumlah_dikembalikan }} eksemplar)
                                @if(!$loop->last)
                                    <br>
                                @endif
                            @endforeach
                        </td>
                        <td>
                            @foreach($return->details as $detail)
                                {{ ucfirst($detail->kondisi_buku) }}
                                @if(!$loop->last)
                                    <br>
                                @endif
                            @endforeach
                        </td>
                        <td>{{ $return->catatan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">
                            Belum ada data pengembalian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
