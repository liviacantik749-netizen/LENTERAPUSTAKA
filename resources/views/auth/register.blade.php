<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>


    <div class="wrapper">
        <div class="card">

            {{-- LEFT PANEL --}}
            <div class="card__left">
                <div class="book-illustration">
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="book-svg">
                        <!-- Rays -->
                        <g class="rays" transform="translate(100,95)">
                            <line x1="0" y1="-62" x2="0" y2="-80" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="30" y1="-54" x2="38" y2="-70" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="54" y1="-30" x2="70" y2="-38" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="62" y1="0"  x2="80" y2="0"  stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="54" y1="30" x2="70" y2="38" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="-30" y1="-54" x2="-38" y2="-70" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="-54" y1="-30" x2="-70" y2="-38" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="-62" y1="0"  x2="-80" y2="0"  stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="-54" y1="30" x2="-70" y2="38" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="-30" y1="54" x2="-38" y2="70" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="0"  y1="62" x2="0"  y2="80" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="30" y1="54" x2="38" y2="70" stroke="#c8b400" stroke-width="2.5" stroke-linecap="round"/>
                        </g>
                        <!-- Book body -->
                        <path d="M55 120 Q100 105 145 120 L148 148 Q100 135 52 148 Z" fill="#8a9a00"/>
                        <!-- Left page -->
                        <path d="M55 72 Q100 60 100 120 L52 148 Q52 100 55 72 Z" fill="#b5c800"/>
                        <!-- Right page -->
                        <path d="M145 72 Q100 60 100 120 L148 148 Q148 100 145 72 Z" fill="#9db000"/>
                        <!-- Spine crease -->
                        <line x1="100" y1="60" x2="100" y2="120" stroke="#6a7a00" stroke-width="1.5"/>
                        <!-- Leaf decoration on left page -->
                        <path d="M80 95 Q88 80 100 88 Q88 90 80 95Z" fill="#4a5800" opacity="0.6"/>
                        <path d="M80 100 Q88 115 100 107 Q88 105 80 100Z" fill="#4a5800" opacity="0.6"/>
                        <line x1="80" y1="97" x2="100" y2="97" stroke="#4a5800" stroke-width="1" opacity="0.7"/>
                    </svg>
                </div>
            </div>

            {{-- RIGHT PANEL --}}
            <div class="card__right">
                <h1 class="form-title">Register</h1>

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" id="registerForm">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="input-group">
                        <input
                            type="text"
                            name="name"
                            id="name"
                            placeholder="Nama Lengkap"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                        >
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                    </div>

                    {{-- Email --}}
                    <div class="input-group">
                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </span>
                    </div>

                    {{-- Password --}}
                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Password"
                            autocomplete="new-password"
                            required
                        >
                        <span class="input-icon toggle-password" data-target="password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </span>
                    </div>

                    {{-- Alamat --}}
                    <div class="input-group">
                        <input
                            type="text"
                            name="address"
                            id="address"
                            placeholder="Alamat"
                            value="{{ old('address') }}"
                            required
                        >
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                                <line x1="12" y1="2" x2="12" y2="5" stroke-width="2"/>
                            </svg>
                        </span>
                    </div>

                    <button type="submit" class="btn-regis" id="submitBtn">
                        <span class="btn-text">register</span>
                        <span class="btn-loader" style="display:none;">
                            <svg class="spinner" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4"/>
                            </svg>
                        </span>
                    </button>

                    <p class="forgot-link">
                        <a href="{{ route('password.request') }}">Forgot password</a>
                    </p>
                </form>
            </div>

        </div>
    </div>

    <script src="{{ asset('js/register.js') }}"></script>
</body>
</html>