
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - RuangBaca</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f6f5fb;
            color: #302b65;
        }

        /* HEADER */
        header {
            background: #302b65;
            color: white;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(48,43,101,0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand h2 {
            font-size: 23px;
            font-weight: 700;
        }

        .brand-icon {
            font-size: 25px;
        }

        header a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 9px;
            transition: 0.2s;
        }

        header a:hover {
            background: rgba(255,255,255,0.13);
        }

        /* MAIN */
        main {
            max-width: 1300px;
            margin: auto;
            padding: 35px 7%;
        }

        /* INTRO */
        .intro {
            margin-bottom: 25px;
        }

        .intro h1 {
            font-size: 25px;
            color: #302b65;
            margin-bottom: 7px;
        }

        .intro p {
            font-size: 13px;
            color: #85819a;
            line-height: 1.8;
        }

        /* SEARCH */
        .search-box {
            background: white;
            padding: 17px;
            border-radius: 14px;
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
            box-shadow: 0 4px 15px rgba(48,43,101,0.04);
        }

        .search-box input,
        .search-box select {
            padding: 12px 14px;
            border: 1px solid #e5e1ef;
            border-radius: 9px;
            outline: none;
            font-size: 12px;
            color: #555;
            background: white;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
        }

        .search-box input:focus,
        .search-box select:focus {
            border-color: #6554b8;
            box-shadow: 0 0 0 3px rgba(101,84,184,0.09);
        }

        .search-box button {
            padding: 11px 23px;
            background: #6554b8;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .search-box button:hover {
            background: #302b65;
        }

        /* BOOK GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(225px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #eeeaf8;
            box-shadow: 0 4px 15px rgba(48,43,101,0.04);
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 24px rgba(48,43,101,0.10);
        }

        /* BOOK COVER */
        .book-cover {
            height: 210px;
            background: #f0edff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 12px;
        }

        .cover-placeholder {
            text-align: center;
            color: #6554b8;
        }

        .cover-placeholder span {
            display: block;
            font-size: 55px;
            margin-bottom: 5px;
        }

        .cover-placeholder p {
            font-size: 11px;
        }

        /* BOOK INFO */
        .card-body {
            padding: 18px;
        }

        .card h3 {
            color: #302b65;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
            line-height: 1.5;
            min-height: 24px;
        }

        .book-info {
            color: #85819a;
            font-size: 12px;
            margin-bottom: 7px;
            line-height: 1.6;
        }

        .stock {
            display: inline-block;
            margin-top: 5px;
            padding: 5px 10px;
            background: #e8f8ef;
            color: #198754;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .stock.empty-stock {
            background: #fdebed;
            color: #dc3545;
        }

        .detail-button {
            display: block;
            text-align: center;
            margin-top: 16px;
            padding: 10px;
            background: #f0edff;
            color: #6554b8;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .detail-button:hover {
            background: #6554b8;
            color: white;
        }

        /* EMPTY */
        .empty {
            background: white;
            border-radius: 14px;
            padding: 45px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(48,43,101,0.04);
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: #302b65;
            font-size: 17px;
            margin-bottom: 7px;
        }

        .empty p {
            color: #9994ae;
            font-size: 12px;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 28px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination a {
            background: white;
            color: #6554b8;
        }

        .pagination span[aria-current="page"] span {
            background: #6554b8;
            color: white;
        }

        .pagination span[aria-disabled="true"] span {
            background: #eeeaf8;
            color: #aaa;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px 15px;
            color: #9994ae;
            font-size: 11px;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            header {
                padding: 15px 5%;
            }

            .brand h2 {
                font-size: 19px;
            }

            header a {
                font-size: 11px;
                padding: 8px;
            }

            main {
                padding: 25px 5%;
            }

            .intro h1 {
                font-size: 21px;
            }

            .search-box {
                flex-wrap: wrap;
            }

            .search-box input {
                flex-basis: 100%;
            }

            .search-box select {
                flex: 1;
                min-width: 0;
            }

            .search-box button {
                padding: 10px 16px;
            }

            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .book-cover {
                height: 160px;
            }

            .card-body {
                padding: 13px;
            }

            .card h3 {
                font-size: 13px;
            }

            .book-info {
                font-size: 10px;
            }
        }

        @media (max-width: 380px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">
        <span class="brand-icon">📚</span>
        <h2>RuangBaca</h2>
    </div>

    <a href="{{ route('siswa.dashboard') }}">
        ← Kembali ke Dashboard
    </a>
</header>

<main>

    <!-- JUDUL KATALOG -->
    <section class="intro">
        <h1>Katalog Buku 📖</h1>
        <p>
            Temukan buku favoritmu dan jelajahi berbagai koleksi
            perpustakaan sekolah.
        </p>
    </section>

    <!-- PENCARIAN DAN FILTER -->
    <form class="search-box" method="GET" action="{{ route('siswa.books.index') }}">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul atau penulis..."
        >

        <select name="kategori">
            <option value="">Semua kategori</option>

            @foreach($categories as $kategori)
                <option
                    value="{{ $kategori }}"
                    @selected(request('kategori') === $kategori)
                >
                    {{ $kategori }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari Buku</button>

    </form>

    <!-- DAFTAR BUKU -->
    @if($books->count())

        <div class="grid">

            @foreach($books as $book)

                <article class="card">

                    <div class="book-cover">

                        @if($book->sampul)
                            <img
                                src="{{ asset('storage/' . $book->sampul) }}"
                                alt="Sampul {{ $book->judul }}"
                            >
                        @else
                            <div class="cover-placeholder">
                                <span>📚</span>
                                <p>Sampul tidak tersedia</p>
                            </div>
                        @endif

                    </div>

                    <div class="card-body">

                        <h3>{{ $book->judul }}</h3>

                        <p class="book-info">
                            Penulis: {{ $book->penulis ?? '-' }}
                        </p>

                        <p class="book-info">
                            Kategori: {{ $book->kategori ?? '-' }}
                        </p>

                        @if($book->stok_tersedia > 0)
                            <span class="stock">
                                Stok tersedia: {{ $book->stok_tersedia }}
                            </span>
                        @else
                            <span class="stock empty-stock">
                                Stok habis
                            </span>
                        @endif

                        <a
                            href="{{ route('siswa.books.show', $book) }}"
                            class="detail-button"
                        >
                            Lihat Detail →
                        </a>

                    </div>

                </article>

            @endforeach

        </div>

        <div class="pagination">
            {{ $books->links() }}
        </div>

    @else

        <div class="empty">
            <div class="empty-icon">📚</div>
            <h3>Buku Tidak Ditemukan</h3>
            <p>
                Maaf, buku yang kamu cari belum tersedia.
                Coba gunakan kata kunci atau kategori lainnya.
            </p>
        </div>

    @endif

</main>

<footer>
    © {{ date('Y') }} RuangBaca - Sistem Informasi Perpustakaan Sekolah
</footer>

</body>
</html>
