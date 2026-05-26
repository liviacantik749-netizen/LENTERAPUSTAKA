<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class AdminBukuController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $buku = Buku::all();
        return view('admin.kelola-buku', compact('buku'));
    }

    public function tambah(Request $request)
{
    $coverPath = null;

    if ($request->hasFile('cover')) {
        $file = $request->file('cover');

        $namaFile = time() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('covers'), $namaFile);

        $coverPath = 'covers/' . $namaFile;
    }

    Buku::create([
        'judul'      => $request->judul,
        'penulis'    => $request->penulis,
        'tahun'      => $request->tahun,
        'stok'       => $request->stok,
        'genre'      => $request->genre,
        'genre_slug' => $request->genre,
        'sinopsis'   => $request->sinopsis,
        'cover'      => $coverPath,
        'color'      => '#'.substr(md5($request->judul), 0, 6),
        'status'     => 'Tersedia',
    ]);

    return redirect()->route('admin.buku')
        ->with('success', 'Buku berhasil ditambahkan!');
}

public function edit(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $data = [
        'judul'    => $request->judul,
        'penulis'  => $request->penulis,
        'tahun'    => $request->tahun,
        'stok'     => $request->stok,
        'genre'    => $request->genre,
        'sinopsis' => $request->sinopsis,
    ];

    // Update cover hanya kalau ada file baru diupload
    if ($request->hasFile('cover')) {
        // Hapus cover lama dari storage
        if ($buku->cover) {
            \Storage::disk('public')->delete($buku->cover);
        }
        $data['cover'] = $request->file('cover')->store('covers', 'public');
    }

    $buku->update($data);
    return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus!');
}

    public function hapus($id)
    {
        Buku::findOrFail($id)->delete();
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus!');
    }
}