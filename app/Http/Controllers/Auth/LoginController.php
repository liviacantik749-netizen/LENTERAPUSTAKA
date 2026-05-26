<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
    $request->session()->regenerate();

    if (Auth::user()->status === 'pending') {
        Auth::logout();
        return back()->withErrors(['email' => 'Akun kamu belum disetujui admin. Silakan tunggu!']);
    }

    session([
        'user_name'    => Auth::user()->name,
        'user_email'   => Auth::user()->email,
        'user_address' => Auth::user()->address,
        'user_status'  => Auth::user()->status,
    ]);
    return redirect()->route('homee');
}

        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}