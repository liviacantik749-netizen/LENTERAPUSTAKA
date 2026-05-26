<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class AdminPetugasController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $petugas = Petugas::all();
        return view('admin.kelola-petugas', compact('petugas'));
    }

    public function tambah(Request $request)
    {
        Petugas::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
            'no_telp'  => $request->no_telp,
        ]);
        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function hapus($id)
    {
        Petugas::findOrFail($id)->delete();
        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil dihapus!');
    }
}