<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class AdminKategoriController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $kategori = Kategori::all();
        return view('admin.kelola-kategori', compact('kategori'));
    }

    public function tambah(Request $request)
    {
        Kategori::create(['nama' => $request->nama]);
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Request $request, $id)
    {
        Kategori::findOrFail($id)->update(['nama' => $request->nama]);
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diupdate!');
    }

    public function hapus($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus!');
    }
}