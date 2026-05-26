<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AkunController;

// Landing Page 1
 Route::get('/', function () {

    $controller = new \App\Http\Controllers\HomeController();

    $bestsellers = array_slice(
        $controller->dataBuku(),
        0,
        5
    );

    return view('home', compact('bestsellers'));

})->name('home');

// Auth
Route::get('/login',    [LoginController::class,  'showLoginForm'])->name('login');
Route::post('/login',   [LoginController::class,  'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register',[RegisterController::class, 'register']);
Route::get('/forgot-password', function () { return view('auth.forgot-password'); })->name('password.request');
Route::post('/logout', function () {
    session()->flush();
    return redirect('/');
})->name('logout');

// Landing Page 2
Route::get('/homee', [HomeController::class, 'index'])->name('homee');

// Buku
Route::get('/buku/{id}',                  [HomeController::class, 'detail'])->name('buku.detail');
Route::get('/buku/{id}/ulasan',           [HomeController::class, 'ulasan'])->name('buku.ulasan');
Route::get('/buku/{id}/pinjam',           [HomeController::class, 'formPinjam'])->name('buku.pinjam');
Route::post('/buku/{id}/pinjam',          [HomeController::class, 'submitPinjam'])->name('buku.pinjam.submit');
Route::get('/buku/{id}/konfirmasi',       [HomeController::class, 'konfirmasiPinjam'])->name('buku.konfirmasi');
Route::post('/buku/{id}/selesai',         [HomeController::class, 'selesaiPinjam'])->name('buku.selesai');
Route::get('/buku/{id}/berhasil',         [HomeController::class, 'berhasilPinjam'])->name('buku.berhasil');
Route::get('/buku/{id}/bukti',            [HomeController::class, 'buktiPinjam'])->name('buku.bukti');
Route::get('/buku/{id}/berhasil-kembali', [HomeController::class, 'berhasilKembali'])->name('buku.berhasil.kembali');
Route::get('/buku/{id}/bukti-kembali',    [HomeController::class, 'buktiKembali'])->name('buku.bukti.kembali');

// Favorit
Route::get('/favorit',         [HomeController::class, 'favorit'])->name('favorit');
Route::post('/favorit/toggle', [HomeController::class, 'toggleFavorit'])->name('favorit.toggle');

// Riwayat
Route::get('/riwayat-pinjam',  [HomeController::class, 'riwayatPinjam'])->name('riwayat.pinjam');
Route::get('/riwayat-kembali', [HomeController::class, 'riwayatKembali'])->name('riwayat.kembali');

// Kembali
Route::post('/kembali/simpan', [HomeController::class, 'simpanKembali'])->name('kembali.simpan');

// Rating
Route::post('/rating/simpan',  [HomeController::class, 'simpanRating'])->name('rating.simpan');
Route::get('/rating/{id}',     [HomeController::class, 'rating'])->name('rating');

// Akun
Route::get('/akun',           [AkunController::class, 'index'])->name('akun');
Route::put('/akun/update',    [AkunController::class, 'update'])->name('akun.update');
Route::post('/akun/password', [AkunController::class, 'gantiPassword'])->name('akun.password');

// Halaman lain
Route::get('/katalog', function () { return view('pages.katalog'); })->name('katalog');
Route::get('/kontak',  function () { return view('pages.kontak'); })->name('kontak');
Route::post('/kontak', function (Request $request) { return "Pesan berhasil dikirim!"; })->name('kontak.kirim');

// Clear session
Route::get('/clear-session', function () {
    session()->forget('riwayat_peminjaman');
    session()->forget('rated_ids');
    session()->forget('favorite_ids');
    session()->forget('riwayat_pengembalian');
    return 'Session cleared!';
});

// Admin
Route::get('/admin/login',  function () { return view('admin.login'); })->name('admin.login');
Route::post('/admin/login', function (Request $request) {
    // Cek hardcode dulu sebelum database
    if ($request->email === 'admin@lenterapustaka.com' && $request->password === 'admin123') {
        session(['admin_name' => 'Admin', 'is_admin' => true]);
        return redirect()->route('admin.dashboard');
    }
    return back()->with('error', 'Email atau password salah!');
})->name('admin.login.post');

Route::get('/admin/dashboard', function () {
    if (!session('is_admin')) return redirect()->route('admin.login');

    $jumlahBuku    = \App\Models\Buku::count();
    $bukuDipinjam  = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
    $bukuTersedia  = $jumlahBuku - $bukuDipinjam;
    $bukuTerlambat = \App\Models\Peminjaman::where('status', 'terlambat')->count();

    // Aktivitas terbaru dari database
    $aktivitas = collect();

    // Peminjaman terbaru
   // Peminjaman terbaru
$peminjaman = \App\Models\Peminjaman::with(['user', 'buku'])
    ->latest()->take(5)->get()
    ->map(fn($p) => [
        'type'       => 'pinjam',
        'teks'       => ($p->user->name ?? '-') . ' Meminjam Buku',
        'sub'        => $p->buku->judul ?? '-',
        'waktu'      => $p->created_at->diffForHumans(),
        'created_at' => $p->created_at,
    ]);

// Pengembalian terbaru
$pengembalian = \App\Models\Pengembalian::with(['user', 'buku'])
    ->latest()->take(5)->get()
    ->map(fn($p) => [
        'type'       => 'kembali',
        'teks'       => ($p->user->name ?? '-') . ' Mengembalikan Buku',
        'sub'        => $p->buku->judul ?? '-',
        'waktu'      => $p->created_at->diffForHumans(),
        'created_at' => $p->created_at,
    ]);

// User baru
$userBaru = \App\Models\User::latest()->take(5)->get()
    ->map(fn($u) => [
        'type'       => 'user',
        'teks'       => 'User Baru Di Tambahkan',
        'sub'        => $u->name,
        'waktu'      => $u->created_at->diffForHumans(),
        'created_at' => $u->created_at,
    ]);

// Ulasan terbaru
$ulasanBaru = \App\Models\Ulasan::with(['user', 'buku'])
    ->latest()->take(5)->get()
    ->map(fn($u) => [
        'type'       => 'ulasan',
        'teks'       => 'Ulasan Baru Untuk Buku',
        'sub'        => $u->buku->judul ?? '-',
        'waktu'      => $u->created_at->diffForHumans(),
        'created_at' => $u->created_at,
    ]);

// Gabungkan dan urutkan berdasarkan tanggal terbaru
$aktivitas = $peminjaman
    ->concat($pengembalian)
    ->concat($userBaru)
    ->concat($ulasanBaru)
    ->sortByDesc('created_at')
    ->take(8)
    ->values();

    return view('admin.dashboard', compact(
        'jumlahBuku', 'bukuDipinjam', 'bukuTersedia', 'bukuTerlambat', 'aktivitas'
    ));
})->name('admin.dashboard');

// Admin Akun
Route::get('/admin/akun',           function () {
    if (!session('is_admin')) return redirect()->route('admin.login');
    return view('admin.akun-admin');
})->name('admin.akun');

Route::post('/admin/akun/update', function (\Illuminate\Http\Request $request) {

    $admin = \App\Models\Petugas::where(
        'nama',
        session('petugas_nama')
    )->first();

    if (!$admin) {
        return back()->with('error', 'Data petugas tidak ditemukan');
    }

    $admin->update([
        'nama'     => $request->name,
        'email'    => $request->email,
        'password' => $request->password,
    ]);

    session([
        'admin_nama'     => $request->name,
        'admin_email'    => $request->email,
        'admin_password' => $request->password,
    ]);

    return back()->with('success', 'Profil berhasil diperbarui');

})->name('admin.akun.update');

Route::post('/admin/akun/password', function (\Illuminate\Http\Request $request) {
    $admin = \App\Models\Admin::find(session('admin_id'));
    if (!$admin || $request->password_lama !== $admin->password) {
        return back()->with('error_password', 'Password lama salah!');
    }
    if ($request->password_baru !== $request->password_konfirmasi) {
        return back()->with('error_password', 'Konfirmasi password tidak cocok!');
    }
    $admin->update(['password' => $request->password_baru]);
    return back()->with('success_password', 'Password berhasil diganti!');
})->name('admin.akun.password');

Route::post('/admin/logout', function () {
    session()->forget(['admin_name', 'is_admin']);
    return redirect()->route('admin.login');
})->name('admin.logout');

// Admin Kelola Buku
Route::get('/admin/buku',                [App\Http\Controllers\AdminBukuController::class, 'index'])->name('admin.buku');
Route::get('/admin/buku/tambah',         function () { return view('admin.tambah-buku'); })->name('admin.buku.tambah.form');
Route::post('/admin/buku',               [App\Http\Controllers\AdminBukuController::class, 'tambah'])->name('admin.buku.tambah');
Route::put('/admin/buku/{id}',           [App\Http\Controllers\AdminBukuController::class, 'edit'])->name('admin.buku.edit');
Route::delete('/admin/buku/{id}',        [App\Http\Controllers\AdminBukuController::class, 'hapus'])->name('admin.buku.hapus');

// Admin Kelola Kategori
Route::get('/admin/kategori',          [App\Http\Controllers\AdminKategoriController::class, 'index'])->name('admin.kategori');
Route::post('/admin/kategori',         [App\Http\Controllers\AdminKategoriController::class, 'tambah'])->name('admin.kategori.tambah');
Route::put('/admin/kategori/{id}',     [App\Http\Controllers\AdminKategoriController::class, 'edit'])->name('admin.kategori.edit');
Route::delete('/admin/kategori/{id}',  [App\Http\Controllers\AdminKategoriController::class, 'hapus'])->name('admin.kategori.hapus');

// Admin Kelola Pengguna
Route::get('/admin/pengguna',            [App\Http\Controllers\AdminPenggunaController::class, 'index'])->name('admin.pengguna');
Route::post('/admin/pengguna/{id}/setuju',[App\Http\Controllers\AdminPenggunaController::class, 'setuju'])->name('admin.pengguna.setuju');
Route::delete('/admin/pengguna/{id}',    [App\Http\Controllers\AdminPenggunaController::class, 'hapus'])->name('admin.pengguna.hapus');
Route::post('/admin/pengguna/{id}/setuju', [App\Http\Controllers\AdminPenggunaController::class, 'setuju'])->name('admin.pengguna.setuju');

// Admin Kelola Petugas
Route::get('/admin/petugas',         [App\Http\Controllers\AdminPetugasController::class, 'index'])->name('admin.petugas');
Route::post('/admin/petugas',        [App\Http\Controllers\AdminPetugasController::class, 'tambah'])->name('admin.petugas.tambah');
Route::delete('/admin/petugas/{id}', [App\Http\Controllers\AdminPetugasController::class, 'hapus'])->name('admin.petugas.hapus');

// Admin Kelola Ulasan
Route::get('/admin/ulasan',          [App\Http\Controllers\AdminUlasanController::class, 'index'])->name('admin.ulasan');
Route::delete('/admin/ulasan/{id}',  [App\Http\Controllers\AdminUlasanController::class, 'hapus'])->name('admin.ulasan.hapus');

// Admin Kelola Peminjaman
Route::get('/admin/peminjaman',              [App\Http\Controllers\AdminPeminjamanController::class, 'index'])->name('admin.peminjaman');
Route::post('/admin/peminjaman/{id}/setuju', [App\Http\Controllers\AdminPeminjamanController::class, 'setuju'])->name('admin.peminjaman.setuju');
Route::delete('/admin/peminjaman/{id}',      [App\Http\Controllers\AdminPeminjamanController::class, 'hapus'])->name('admin.peminjaman.hapus');

// Admin Kelola Pengembalian
Route::get('/admin/pengembalian',            [App\Http\Controllers\AdminPengembalianController::class, 'index'])->name('admin.pengembalian');
Route::post('/admin/pengembalian/{id}/proses',[App\Http\Controllers\AdminPengembalianController::class, 'proses'])->name('admin.pengembalian.proses');

Route::get('/admin/laporan', function () {

    if (!session('is_admin')) {
        return redirect()->route('admin.login');
    }

    $buku = \App\Models\Buku::all();

    $peminjaman = \App\Models\Peminjaman::with([
        'user',
        'buku'
    ])->latest()->get();

    $pengembalian = \App\Models\Pengembalian::with([
        'user',
        'buku'
    ])->latest()->get();

    $pengguna = \App\Models\User::all();

    return view('admin.laporan', compact(
        'buku',
        'peminjaman',
        'pengembalian',
        'pengguna'
    ));

})->name('admin.laporan');


/// LOGIN PETUGAS

Route::get('/petugas/login', function () {
    return view('petugas.login');
});

Route::post('/petugas/login', function (Request $request) {

    $petugas = \App\Models\Petugas::where('email', $request->email)
        ->where('nama', $request->nama_pengguna)
        ->first();

    if (!$petugas || $request->password != $petugas->password) {
        return back()->with('error', 'Email atau password salah');
    }

    session([
        'is_petugas' => true,
        'petugas_nama' => $petugas->nama
    ]);

    return redirect('/dashboard-petugas');
});


/// LOGOUT PETUGAS

Route::post('/petugas/logout', function () {

    session()->forget([
        'is_petugas',
        'petugas_nama'
    ]);

    return redirect('/petugas/login');

})->name('petugas.logout');


/// DASHBOARD PETUGAS

Route::get('/dashboard-petugas', function () {

    if (!session()->has('is_petugas')) {
        return redirect('/petugas/login');
    }

    $jumlahBuku    = \App\Models\Buku::count();
    $bukuDipinjam  = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
    $bukuTersedia  = $jumlahBuku - $bukuDipinjam;
    $bukuTerlambat = \App\Models\Peminjaman::where('status', 'terlambat')->count();

    $peminjaman = \App\Models\Peminjaman::with(['user', 'buku'])
    ->latest()->take(5)->get()
    ->map(fn($p) => [
        'type'       => 'pinjam',
        'teks'       => ($p->user->name ?? '-') . ' Meminjam Buku',
        'sub'        => $p->buku->judul ?? '-',
        'waktu'      => $p->created_at->diffForHumans(),
        'created_at' => $p->created_at,
    ]);

$pengembalian = \App\Models\Pengembalian::with(['user', 'buku'])
    ->latest()->take(5)->get()
    ->map(fn($p) => [
        'type'       => 'kembali',
        'teks'       => ($p->user->name ?? '-') . ' Mengembalikan Buku',
        'sub'        => $p->buku->judul ?? '-',
        'waktu'      => $p->created_at->diffForHumans(),
        'created_at' => $p->created_at,
    ]);

$userBaru = \App\Models\User::latest()->take(5)->get()
    ->map(fn($u) => [
        'type'       => 'user',
        'teks'       => 'User Baru Di Tambahkan',
        'sub'        => $u->name,
        'waktu'      => $u->created_at->diffForHumans(),
        'created_at' => $u->created_at,
    ]);

$ulasanBaru = \App\Models\Ulasan::with(['user', 'buku'])
    ->latest()->take(5)->get()
    ->map(fn($u) => [
        'type'       => 'ulasan',
        'teks'       => 'Ulasan Baru Untuk Buku',
        'sub'        => $u->buku->judul ?? '-',
        'waktu'      => $u->created_at->diffForHumans(),
        'created_at' => $u->created_at,
    ]);

$aktivitas = $peminjaman
    ->concat($pengembalian)
    ->concat($userBaru)
    ->concat($ulasanBaru)
    ->sortByDesc('created_at')
    ->take(8)
    ->values();

    return view('petugas.dashboard', compact(
        'jumlahBuku',
        'bukuDipinjam',
        'bukuTersedia',
        'bukuTerlambat',
        'aktivitas'
    ));

    })->name('petugas.dashboard');

    Route::get('/petugas/buku', function () {
    if (!session()->has('is_petugas')) {
        return redirect('/petugas/login');
    }
    $buku = \App\Models\Buku::all();
    return view('petugas.kelola-buku', compact('buku'));
})->name('petugas.buku');

Route::post('/petugas/buku/{id}/hapus', function ($id) {
    \App\Models\Buku::findOrFail($id)->delete();

    return redirect('/petugas/buku')
        ->with('success', 'Buku berhasil dihapus!');
})->name('petugas.buku.hapus');

Route::get('/petugas/peminjaman', function () {

    if (!session()->has('is_petugas')) {
        return redirect('/petugas/login');
    }

    $peminjaman = \App\Models\Peminjaman::with(['user','buku'])->get();

    return view('petugas.kelola-peminjaman', compact('peminjaman'));

})->name('petugas.peminjaman');


Route::get('/petugas/pengembalian', function () {

    if (!session()->has('is_petugas')) {
        return redirect('/petugas/login');
    }

    $pengembalian = \App\Models\Pengembalian::with(['user','buku'])->get();

    return view('petugas.kelola-pengembalian', compact('pengembalian'));

})->name('petugas.pengembalian');

Route::get('/petugas/akun', function () {

    if (!session()->has('is_petugas')) {
        return redirect('/petugas/login');
    }

    $petugas = \App\Models\Petugas::where('nama', session('petugas_nama'))->first();

    return view('petugas.akun-petugas', compact('petugas'));

})->name('petugas.akun');

Route::post('/petugas/akun/update', function (\Illuminate\Http\Request $request) {

    $petugas = \App\Models\Petugas::where(
        'nama',
        session('petugas_nama')
    )->first();

    if (!$petugas) {
        return back()->with('error', 'Data petugas tidak ditemukan');
    }

    $petugas->update([
        'nama'     => $request->name,
        'email'    => $request->email,
        'password' => $request->password,
    ]);

    session([
        'petugas_nama'     => $request->name,
        'petugas_email'    => $request->email,
        'petugas_password' => $request->password,
    ]);

    return back()->with('success', 'Profil berhasil diperbarui');

})->name('petugas.akun.update');

Route::get('/petugas/laporan', function () {

    if (!session()->has('is_petugas')) {
        return redirect('/petugas/login');
    }

    $buku = \App\Models\Buku::all();

    $peminjaman = \App\Models\Peminjaman::with([
        'user',
        'buku'
    ])->latest()->get();

    $pengembalian = \App\Models\Pengembalian::with([
        'user',
        'buku'
    ])->latest()->get();

    $pengguna = \App\Models\User::all();

    return view('petugas.laporan', compact(
        'buku',
        'peminjaman',
        'pengembalian',
        'pengguna'
    ));

})->name('petugas.laporan');