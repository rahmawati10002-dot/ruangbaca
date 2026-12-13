<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $primaryKey = 'id_book';

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'sampul',
        'isbn',
        'sinopsis',
        'lokasi_rak',
        'stok_total',
        'stok_tersedia',
    ];
}
