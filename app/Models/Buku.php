<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $fillable = [
        'judul', 'penulis', 'tahun', 'stok',
        'genre', 'genre_slug', 'color', 'cover',
        'sinopsis', 'status'
    ];
}