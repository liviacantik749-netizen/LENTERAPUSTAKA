<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;

class AdminUlasanController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $ulasan = Ulasan::with(['user', 'buku'])->latest()->get();
        return view('admin.kelola-ulasan', compact('ulasan'));
    }

    public function hapus($id)
    {
        Ulasan::findOrFail($id)->delete();
        return redirect()->route('admin.ulasan')->with('success', 'Ulasan berhasil dihapus!');
    }
}