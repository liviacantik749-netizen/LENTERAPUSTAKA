<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminPenggunaController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $pengguna = User::all();
        return view('admin.kelola-pengguna', compact('pengguna'));
    }

    public function setuju($id)
    {
        User::findOrFail($id)->update(['status' => 'aktif']);
        return redirect()->route('admin.pengguna')->with('success', 'Pengguna berhasil disetujui!');
    }

    public function hapus($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.pengguna')->with('success', 'Pengguna berhasil dihapus!');
    }
}