<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User; // tambah ini

class AdminLaporanController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');

        $buku         = Buku::all();
        $peminjaman   = Peminjaman::with(['user', 'buku'])->latest()->get();
        $pengembalian = Pengembalian::with(['user', 'buku'])->latest()->get();
        $pengguna     = User::latest()->get(); // tambah ini

        return view('admin.laporan', compact('buku', 'peminjaman', 'pengembalian', 'pengguna')); // tambah 'pengguna'
    }
}