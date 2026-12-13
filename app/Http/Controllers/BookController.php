<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // Menampilkan semua data buku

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

    // Filter berdasarkan kategori
    if ($request->filled('kategori')) {
        $query->where('kategori', $request->kategori);
    }

    // Daftar kategori untuk pilihan filter
    $categories = Book::whereNotNull('kategori')
        ->where('kategori', '!=', '')
        ->distinct()
        ->orderBy('kategori')
        ->pluck('kategori');

    // Pagination 10 buku per halaman
    $books = $query->orderBy('judul')
        ->paginate(10)
        ->withQueryString();

    return view('admin.books.index', compact(
        'books',
        'categories'
    ));
}


    // Menampilkan form tambah buku
    public function create()
    {
        return view('admin.books.create');
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'kategori' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20|unique:books,isbn',
'sinopsis' => 'nullable|string',
            'sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi_rak' => 'nullable|string|max:255',
            'stok_total' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0|lte:stok_total',
        ]);

        if ($request->hasFile('sampul')) {
            $validated['sampul'] = $request->file('sampul')
                ->store('sampul-buku', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan detail buku
    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    // Menampilkan form edit buku
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    // Memperbarui data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'kategori' => 'nullable|string|max:255',
           'isbn' => [
    'nullable',
    'string',
    'max:20',
    Rule::unique('books', 'isbn')->ignore($book->id_book, 'id_book'),
],
'sinopsis' => 'nullable|string',
            'sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi_rak' => 'nullable|string|max:255',
            'stok_total' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0|lte:stok_total',
        ]);

        if ($request->hasFile('sampul')) {
            if ($book->sampul) {
                Storage::disk('public')->delete($book->sampul);
            }

            $validated['sampul'] = $request->file('sampul')
                ->store('sampul-buku', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus buku
    public function destroy(Book $book)
    {
        if ($book->sampul) {
            Storage::disk('public')->delete($book->sampul);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
