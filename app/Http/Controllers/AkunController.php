<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function index()
    {
        return view('akun');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        // Simpan ke session
        session([
            'user_name'    => $request->name,
            'user_email'   => $request->email,
            'user_address' => $request->address,
        ]);

        return redirect()->route('akun')->with('success', 'Profil berhasil diupdate!');
    }

    public function gantiPassword(Request $request)
    {
        $request->validate([
            'password_lama'       => 'required',
            'password_baru'       => 'required|min:6',
            'password_konfirmasi' => 'required|same:password_baru',
        ]);

        // Cek password lama
        if ($request->password_lama !== session('user_password', '')) {
            return back()->with('error_password', 'Password lama salah!');
        }

        session(['user_password' => $request->password_baru]);

        return back()->with('success_password', 'Password berhasil diganti!');
    }
}