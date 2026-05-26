<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>LenteraPustaka – Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}"/>
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav id="navbar">
        <div class="logo">
            <svg class="logo-icon" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="4"  y="10" width="10" height="26" rx="2" fill="#c8972a"/>
                <rect x="16" y="6"  width="10" height="30" rx="2" fill="#5c3d1e"/>
                <rect x="28" y="10" width="10" height="26" rx="2" fill="#c8972a"/>
                <path d="M8 4 Q22 0 36 4" stroke="#2c1a0e" stroke-width="2" fill="none"/>
            </svg>
            <div class="logo-text">Lentera<br>Pustaka</div>
        </div>

        <ul class="nav-links">
            <li><a href="{{ route('homee') }}">Home</a></li>
            <li><a href="{{ route('homee') }}#katalog">Katalog</a></li>
            <li><a href="{{ route('riwayat.pinjam') }}">Pinjam</a></li>
            <li><a href="{{ route('riwayat.kembali') }}">Kembali</a></li>
            <li><a href="{{ route('homee') }}#kontak">Kontak</a></li>
        </ul>

        <div class="nav-btns">
           <a href="{{ route('akun') }}" class="btn-signin">{{ session('user_name', 'Akun') }}</a>
            <button class="btn-signin" onclick="document.getElementById('popupLogout').style.display='flex'">
    LOG OUT
</button>

{{-- Popup Logout --}}
<div id="popupLogout" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; padding:40px; text-align:center; display:flex; flex-direction:column; gap:20px; min-width:300px;">
        <p style="font-size:18px; font-weight:700; color:#1a1a1a; margin:0;">Apakah Anda Yakin<br>Ingin Keluar?</p>
        <div style="display:flex; gap:12px; justify-content:center;">
            <button onclick="document.getElementById('popupLogout').style.display='none'"
                style="padding:10px 30px; background:#c8c0b4; color:#555; border:none; border-radius:8px; font-size:15px; font-weight:700; cursor:pointer;">
                Tidak
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    style="padding:10px 30px; background:#3b2314; color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:700; cursor:pointer;">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    {{-- ===== CONTENT ===== --}}
    @yield('content')

    {{-- ===== FOOTER ===== --}}
    <footer>
        <p>© {{ date('Y') }} LenteraPustaka — Perpustakaan Digital Indonesia</p>
    </footer>

    <script src="{{ asset('js/home.js') }}"></script>
    @stack('scripts')
</body>
</html>