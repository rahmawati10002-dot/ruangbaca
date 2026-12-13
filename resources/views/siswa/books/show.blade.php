
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - RuangBaca</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f4fa;
            color: #333;
        }

        header {
            background: #302B65;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        main {
            padding: 40px 7%;
        }

        .detail-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 35px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .cover img, .no-cover {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }

        .no-cover {
            background: #eeeaf8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6554B8;
        }

        h1 {
            color: #302B65;
            margin-bottom: 15px;
        }

        .info p {
            margin-bottom: 12px;
            color: #555;
        }

        .sinopsis {
            margin-top: 25px;
            line-height: 1.8;
        }

        .stock {
            display: inline-block;
            background: #e8f5ed;
            color: #23834b;
            padding: 8px 14px;
            border-radius: 7px;
            margin-top: 15px;
            font-weight: 600;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 20px;
            background: #302B65;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        @media (max-width: 650px) {
            .detail-container {
                grid-template-columns: 1fr;
            }

            .cover {
                max-width: 250px;
            }
        }
    </style>
</head>
<body>

<header>
    <h2>📚 RuangBaca</h2>

@if ($book->stok_tersedia > 0)
    <form action="{{ route('siswa.borrowings.store') }}" method="POST"
          style="margin-top: 25px;">
        @csrf

        <input type="hidden" name="id_book" value="{{ $book->id_book }}">

        <label for="jumlah" style="display:block; margin-bottom:8px;">
            Jumlah Buku
        </label>

        <input type="number"
               name="jumlah"
               id="jumlah"
               min="1"
               max="{{ $book->stok_tersedia }}"
               value="1"
               required
               style="padding:10px; width:100px; border:1px solid #ddd; border-radius:7px;">

        <button type="submit"
                style="display:block; margin-top:15px; padding:12px 22px;
                background:#6554B8; color:white; border:0;
                border-radius:8px; cursor:pointer;">
            Ajukan Peminjaman
        </button>
    </form>
@else
    <p style="color:red; margin-top:20px;">Stok buku sedang habis.</p>
@endif

    <a href="{{ route('siswa.books.index') }}">Kembali ke Katalog</a>
</header>

<main>
    <div class="detail-container">

        <div class="cover">
            @if ($book->sampul)
                <img src="{{ asset('storage/' . $book->sampul) }}"
                     alt="{{ $book->judul }}">
            @else
                <div class="no-cover">Tidak Ada Sampul</div>
            @endif
        </div>

        <div class="info">
            <h1>{{ $book->judul }}</h1>

            <p><strong>Penulis:</strong> {{ $book->penulis }}</p>
            <p><strong>Penerbit:</strong> {{ $book->penerbit ?? '-' }}</p>
            <p><strong>Tahun Terbit:</strong> {{ $book->tahun_terbit ?? '-' }}</p>
            <p><strong>Kategori:</strong> {{ $book->kategori ?? '-' }}</p>
            <p><strong>ISBN:</strong> {{ $book->isbn ?? '-' }}</p>
            <p><strong>Lokasi Rak:</strong> {{ $book->lokasi_rak ?? '-' }}</p>

            <div class="stock">
                Stok tersedia: {{ $book->stok_tersedia }}
            </div>

            <div class="sinopsis">
                <h3>Sinopsis</h3>
                <p>{{ $book->sinopsis ?? 'Sinopsis belum tersedia.' }}</p>
            </div>

            <a href="{{ route('siswa.books.index') }}" class="back">
                Kembali
            </a>
        </div>

    </div>
</main>

</body>
</html>
