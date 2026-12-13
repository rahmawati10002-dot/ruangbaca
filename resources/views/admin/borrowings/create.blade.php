
@extends('layouts.admin')

@section('content')
<div class="content-card">
    <h2>Tambah Peminjaman</h2>

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Nama Siswa</label>
            <select name="id_user" required style="width: 100%; padding: 10px; margin-top: 6px;">
                <option value="">-- Pilih Siswa --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id_user }}" {{ old('id_user') == $student->id_user ? 'selected' : '' }}>
                        {{ $student->name }} - {{ $student->nis }}
                    </option>
                @endforeach
            </select>
            @error('id_user')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Tanggal Jatuh Tempo</label>
            <input type="date" name="tanggal_jatuh_tempo"
                   value="{{ old('tanggal_jatuh_tempo') }}"
                   min="{{ date('Y-m-d') }}" required
                   style="width: 100%; padding: 10px; margin-top: 6px;">
            @error('tanggal_jatuh_tempo')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>

        <h3>Daftar Buku</h3>

        <div id="daftar-buku">
            <div class="baris-buku" style="display: flex; gap: 10px; margin-bottom: 12px;">
                <select name="book_ids[]" required style="flex: 3; padding: 10px;">
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id_book }}">
                            {{ $book->judul }} (Stok: {{ $book->stok_tersedia }})
                        </option>
                    @endforeach
                </select>

                <input type="number" name="quantities[]" min="1" value="1"
                       required style="flex: 1; padding: 10px;" placeholder="Jumlah">
            </div>
        </div>

        <button type="button" onclick="tambahBarisBuku()"
                style="background: #64748b; color: white; padding: 9px 14px; border: none; border-radius: 5px; cursor: pointer;">
            + Tambah Buku
        </button>

        @error('book_ids')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <div style="margin-top: 20px;">
            <label>Catatan (Opsional)</label>
            <textarea name="catatan" rows="3"
                      style="width: 100%; padding: 10px; margin-top: 6px;">{{ old('catatan') }}</textarea>
        </div>

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit"
                    style="background: #302b65; color: white; padding: 10px 18px; border: none; border-radius: 5px; cursor: pointer;">
                Simpan Peminjaman
            </button>

            <a href="{{ route('borrowings.index') }}"
               style="background: #64748b; color: white; padding: 10px 18px; border-radius: 5px; text-decoration: none;">
                Kembali
            </a>
        </div>
    </form>
</div>

<script>
    function tambahBarisBuku() {
        const daftar = document.getElementById('daftar-buku');
        const baris = document.querySelector('.baris-buku').cloneNode(true);

        baris.querySelector('select').value = '';
        baris.querySelector('input').value = 1;

        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.textContent = 'Hapus';
        tombolHapus.style.cssText = 'background: #dc2626; color: white; border: none; border-radius: 5px; padding: 8px 12px; cursor: pointer;';
        tombolHapus.onclick = function () {
            baris.remove();
        };

        baris.appendChild(tombolHapus);
        daftar.appendChild(baris);
    }
</script>
@endsection
