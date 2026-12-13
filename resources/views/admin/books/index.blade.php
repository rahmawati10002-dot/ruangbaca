
@extends('layouts.admin')

@section('title', 'Data Buku - RuangBaca')

@section('content')

<style>
    .page-title {
        margin-bottom: 10px;
    }

    .page-description {
        color: #555;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        background: #6554b8;
        color: white;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
    }

    .btn:hover {
        background: #50419c;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 20px 0;
        align-items: center;
    }

    .filter-form input,
    .filter-form select {
        padding: 10px 12px;
        border: 1px solid #d5d2e5;
        border-radius: 6px;
        font-size: 14px;
    }

    .filter-form input {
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

    .action-edit {
        color: #6554b8;
        text-decoration: none;
        margin-right: 8px;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
        padding: 7px 12px;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #b02a37;
    }

    .empty-data {
        text-align: center;
        color: #777;
        padding: 25px;
    }

    .book-cover {
        width: 55px;
        height: 75px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    .no-cover {
        width: 55px;
        height: 75px;
        background: #eeeaf8;
        color: #6554b8;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        text-align: center;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }
</style>

<div class="content-card">

    <h2 class="page-title">Data Buku</h2>

    <p class="page-description">
        Kelola data koleksi buku perpustakaan RuangBaca.
    </p>

    <a href="{{ route('books.create') }}" class="btn">
        + Tambah Buku
    </a>

    {{-- Form pencarian dan filter --}}
    <form action="{{ route('books.index') }}" method="GET" class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Cari judul atau penulis buku..."
            value="{{ request('search') }}"
        >

        <select name="kategori">
            <option value="">Semua Kategori</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category }}"
                    {{ request('kategori') == $category ? 'selected' : '' }}
                >
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-search">
            Cari
        </button>

        <a href="{{ route('books.index') }}" class="btn-reset">
            Reset
        </a>

    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Sampul</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Stok Total</th>
                <th>Stok Tersedia</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>
                        {{ $books->firstItem() + $loop->index }}
                    </td>

                    <td>
                        @if ($book->sampul)
                            <img
                                src="{{ asset('storage/' . $book->sampul) }}"
                                alt="Sampul {{ $book->judul }}"
                                class="book-cover"
                            >
                        @else
                            <div class="no-cover">
                                Tanpa<br>Sampul
                            </div>
                        @endif
                    </td>

                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->kategori }}</td>
                    <td>{{ $book->stok_total }}</td>
                    <td>{{ $book->stok_tersedia }}</td>

                   <td>
    <a
        href="{{ route('books.show', $book->id_book) }}"
        class="action-edit"
    >
        Detail
    </a>

    <a
        href="{{ route('books.edit', $book->id_book) }}"
        class="action-edit"
    >
        Edit
    </a>

                        <form
                            action="{{ route('books.destroy', $book->id_book) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8" class="empty-data">
                        Buku tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrapper">
        {{ $books->links() }}
    </div>

</div>

@endsection
