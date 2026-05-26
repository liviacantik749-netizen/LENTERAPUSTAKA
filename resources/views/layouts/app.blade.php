<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>LenteraPustaka – Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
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
            <li><a href="#home">Home</a></li>
            <li><a href="#katalog">Katalog</a></li>
            <li><a href="#about">About As</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>

        <div class="nav-btns">
            <a href="{{ route('login') }}" class="btn-signin">LOG IN</a>
            <button class="btn-signin" onclick="window.location.href='{{ route('register') }}'">
                SIGN UP
            </button>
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

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>