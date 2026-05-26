<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $fillable = [
        'peminjaman_id', 'user_id', 'buku_id',
        'tgl_pinjam', 'tgl_kembali', 'tgl_dikembalikan',
        'status', 'denda'
    ];

    protected $casts = [
        'tgl_pinjam'       => 'date',
        'tgl_kembali'      => 'date',
        'tgl_dikembalikan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}