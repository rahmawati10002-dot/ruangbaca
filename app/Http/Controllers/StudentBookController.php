<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class StudentBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // Pencarian judul dan penulis
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Daftar kategori
        $categories = Book::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Hanya menampilkan buku yang stoknya tersedia
        $books = $query->where('stok_tersedia', '>', 0)
            ->orderBy('judul')
            ->paginate(12)
            ->withQueryString();

        return view('siswa.books.index', compact(
            'books',
            'categories'
        ));
    }

    public function show(Book $book)
    {
        return view('siswa.books.show', compact('book'));
    }
}
