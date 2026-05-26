<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class PetugasAuthController extends Controller
{
    // tampil login
    public function index()
    {
        return view('petugas.login');
    }

    // proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // cek email
        $petugas = Petugas::where('email', $request->email)->first();

        // cek password
        if ($petugas && Hash::check($request->password, $petugas->password))
        {
            // simpan session
            session([
                'petugas_id' => $petugas->id,
                'admin_name' => $petugas->nama,  // sesuaikan dengan nama kolom di tabel petugas
            ]);
            
            return redirect('/dashboard-petugas');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // logout
    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}