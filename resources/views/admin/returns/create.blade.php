
@extends('layouts.admin')

@section('content')
<div class="content-card">
    <h2>Tambah Pengembalian</h2>

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('returns.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 20px;">
            <label>Transaksi Peminjaman</label>
            <select name="id_borrowing" id="id_borrowing" required
                    style="width: 100%; padding: 10px; margin-top: 6px;">
                <option value="">-- Pilih Transaksi --</option>

                @foreach($borrowings as $borrowing)
                    <option value="{{ $borrowing->id_borrowing }}"
                        {{ old('id_borrowing') == $borrowing->id_borrowing ? 'selected' : '' }}>
                        {{ $borrowing->student->name }}
                        - Peminjaman #{{ $borrowing->id_borrowing }}
                        ({{ $borrowing->tanggal_pengajuan->format('d-m-Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <h3>Daftar Buku yang Dikembalikan</h3>

        <div id="daftar-detail">
            @foreach($borrowings as $borrowing)
                @foreach($borrowing->details as $detail)
                    @php
                        $sudahKembali = $detail->returnDetails->sum('jumlah_dikembalikan');
                        $sisa = $detail->jumlah - $sudahKembali;
                    @endphp

                    @if($sisa > 0)
                        <div class="baris-detail"
                             data-borrowing="{{ $borrowing->id_borrowing }}"
                             style="border: 1px solid #ddd; padding: 15px; border-radius: 6px; margin-bottom: 12px;">

                            <strong>{{ $detail->book->judul }}</strong>
                            <p>Sisa pinjaman: {{ $sisa }} eksemplar</p>

                            <input type="hidden" name="detail_ids[]"
                                   value="{{ $detail->id_detail }}" disabled>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <div>
                                    <label>Jumlah Dikembalikan</label>
                                    <input type="number" name="quantities[]"
                                           min="1" max="{{ $sisa }}" value="{{ $sisa }}"
                                           disabled required style="padding: 9px; width: 130px;">
                                </div>

                                <div>
                                    <label>Kondisi Buku</label>
                                    <select name="conditions[]" disabled required
                                            style="padding: 9px;">
                                        <option value="baik">Baik</option>
                                        <option value="rusak">Rusak</option>
                                        <option value="hilang">Hilang</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endforeach
        </div>

        <div style="margin-top: 20px;">
            <label>Catatan (Opsional)</label>
            <textarea name="catatan" rows="3"
                      style="width: 100%; padding: 10px;">{{ old('catatan') }}</textarea>
        </div>

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit"
                    style="background: #302b65; color: white; padding: 10px 18px; border: none; border-radius: 5px; cursor: pointer;">
                Simpan Pengembalian
            </button>

            <a href="{{ route('returns.index') }}"
               style="background: #64748b; color: white; padding: 10px 18px; border-radius: 5px; text-decoration: none;">
                Kembali
            </a>
        </div>
    </form>
</div>

<script>
    const pilihanTransaksi = document.getElementById('id_borrowing');
    const barisDetail = document.querySelectorAll('.baris-detail');

    function tampilkanBuku() {
        const id = pilihanTransaksi.value;

        barisDetail.forEach(function(baris) {
            const cocok = baris.dataset.borrowing === id;

            baris.style.display = cocok ? 'block' : 'none';

            baris.querySelectorAll('input, select').forEach(function(input) {
                input.disabled = !cocok;
            });
        });
    }

    pilihanTransaksi.addEventListener('change', tampilkanBuku);
    tampilkanBuku();
</script>
@endsection
