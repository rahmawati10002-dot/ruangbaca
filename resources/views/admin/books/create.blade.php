
@extends('layouts.admin')

@section('title', 'Tambah Buku - RuangBaca')

@section('content')

<style>
    .form-card {
        background: white;
        max-width: 800px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .form-card h2 {
        margin-top: 0;
        margin-bottom: 10px;
    }

    .form-description {
        color: #666;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #d5d2e5;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #6554b8;
    }

    .cover-preview {
        width: 150px;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
        margin-top: 12px;
        display: none;
    }

    .cover-help {
        color: #777;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-save, .btn-back {
        padding: 10px 17px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-save {
        background: #6554b8;
        color: white;
    }

    .btn-back {
        background: #eee;
        color: #302b65;
    }

    .error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    .error-box {
        background: #fff0f0;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
</style>

<div class="form-card">

    <h2>Tambah Buku</h2>

    <p class="form-description">
        Masukkan informasi buku yang akan ditambahkan.
    </p>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li class="error">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @php
            $fields = [
                'judul' => 'Judul Buku',
                'penulis' => 'Penulis',
                'penerbit' => 'Penerbit',
                'tahun_terbit' => 'Tahun Terbit',
                'isbn' => 'ISBN',
                'kategori' => 'Kategori',
                'lokasi_rak' => 'Lokasi Rak',
                'stok_total' => 'Stok Total',
                'stok_tersedia' => 'Stok Tersedia',
            ];
        @endphp

        @foreach ($fields as $field => $label)
            <div class="form-group">
                <label>{{ $label }}</label>

                <input
                    type="{{ $field === 'tahun_terbit' || str_starts_with($field, 'stok_') ? 'number' : 'text' }}"
                    name="{{ $field }}"
                    value="{{ old($field, in_array($field, ['stok_total', 'stok_tersedia']) ? 0 : '') }}"
                    @if (in_array($field, ['judul', 'penulis', 'stok_total', 'stok_tersedia'])) required @endif
                    @if (str_starts_with($field, 'stok_')) min="0" @endif
                >

                @error($field)
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        <div class="form-group">
            <label for="sinopsis">Sinopsis Buku</label>

            <textarea
                name="sinopsis"
                id="sinopsis"
                rows="5"
                placeholder="Tuliskan ringkasan isi buku..."
            >{{ old('sinopsis') }}</textarea>

            @error('sinopsis')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="sampul">Sampul Buku</label>

            <input
                type="file"
                name="sampul"
                id="sampul"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <p class="cover-help">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            <img
                id="preview-sampul"
                class="cover-preview"
                alt="Pratinjau sampul buku"
            >

            @error('sampul')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('books.index') }}" class="btn-back">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Buku
            </button>
        </div>
    </form>

</div>

<script>
    document.getElementById('sampul').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview-sampul');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
            preview.removeAttribute('src');
        }
    });
</script>

@endsection
