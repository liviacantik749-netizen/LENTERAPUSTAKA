<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Carbon\Carbon;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');

        $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();

        // Update status terlambat otomatis
        foreach ($peminjaman as $p) {
            if ($p->status === 'dipinjam' && Carbon::now()->gt($p->tgl_kembali)) {
                $p->update(['status' => 'terlambat']);
            }
        }

        $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();

        return view('admin.kelola-peminjaman', compact('peminjaman'));
    }

    public function setuju($id)
    {
        Peminjaman::findOrFail($id)->update(['status' => 'dipinjam']);
        return redirect()->route('admin.peminjaman')->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function hapus($id)
    {
        Peminjaman::findOrFail($id)->delete();
        return redirect()->route('admin.peminjaman')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}