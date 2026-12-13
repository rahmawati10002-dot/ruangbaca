
@extends('layouts.admin')

@section('title', 'Detail Buku - RuangBaca')

@section('content')

<style>
    .detail-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
        max-width: 900px;
    }

    .detail-header {
        margin-bottom: 25px;
    }

    .detail-header p {
        color: #666;
    }

    .detail-content {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .cover-box {
        width: 190px;
        flex-shrink: 0;
    }

    .cover-box img {
        width: 190px;
        height: 260px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .no-cover {
        width: 190px;
        height: 260px;
        background: #eeeaf8;
        color: #6554b8;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
    }

    .book-info {
        flex: 1;
        min-width: 250px;
    }

    .book-info h3 {
        color: #302b65;
        font-size: 23px;
        margin-top: 0;
    }

    .info-row {
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .info-label {
        color: #777;
        display: inline-block;
        width: 145px;
    }

    .info-value {
        font-weight: 600;
        color: #333;
    }

    .synopsis-section {
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .synopsis-section h4 {
        color: #302b65;
        margin-bottom: 10px;
    }

    .synopsis-text {
        color: #555;
        line-height: 1.7;
        white-space: pre-line;
    }

    .detail-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-edit, .btn-back {
        padding: 10px 17px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-edit {
        background: #6554b8;
        color: white;
    }

    .btn-back {
        background: #eee;
        color: #302b65;
    }
</style>

<div class="detail-card">

    <div class="detail-header">
        <h2>Detail Buku</h2>
        <p>Informasi lengkap koleksi buku RuangBaca.</p>
    </div>

    <div class="detail-content">

        <div class="cover-box">
            @if ($book->sampul)
                <img
                    src="{{ asset('storage/' . $book->sampul) }}"
                    alt="Sampul {{ $book->judul }}"
                >
            @else
                <div class="no-cover">
                    Belum Ada Sampul
                </div>
            @endif
        </div>

        <div class="book-info">

            <h3>{{ $book->judul }}</h3>

            <div class="info-row">
                <span class="info-label">Penulis</span>
                <span class="info-value">{{ $book->penulis }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Penerbit</span>
                <span class="info-value">{{ $book->penerbit ?? '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Tahun Terbit</span>
                <span class="info-value">{{ $book->tahun_terbit ?? '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Kategori</span>
                <span class="info-value">{{ $book->kategori ?? '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">ISBN</span>
                <span class="info-value">{{ $book->isbn ?? '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Lokasi Rak</span>
                <span class="info-value">{{ $book->lokasi_rak ?? '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Stok Total</span>
                <span class="info-value">{{ $book->stok_total }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Stok Tersedia</span>
                <span class="info-value">{{ $book->stok_tersedia }}</span>
            </div>

        </div>

    </div>

    <div class="synopsis-section">
        <h4>Sinopsis Buku</h4>

        <div class="synopsis-text">
            {{ $book->sinopsis ?: 'Belum ada sinopsis untuk buku ini.' }}
        </div>
    </div>

    <div class="detail-actions">

        <a href="{{ route('books.index') }}" class="btn-back">
            Kembali
        </a>

        <a href="{{ route('books.edit', $book->id_book) }}" class="btn-edit">
            Edit Buku
        </a>

    </div>

</div>

@endsection
