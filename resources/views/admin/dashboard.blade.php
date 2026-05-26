<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LenteraPustaka</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>

<div class="admin-wrapper">

    {{-- Sidebar --}}
    <div class="admin-sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-img" onerror="this.style.display='none'">
            <svg width="80" height="80" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                @for($i = 0; $i < 16; $i++)
                <line x1="40" y1="40"
                    x2="{{ 40 + 36 * cos(deg2rad($i * 22.5)) }}"
                    y2="{{ 40 + 36 * sin(deg2rad($i * 22.5)) }}"
                    stroke="#c8a020" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
                @endfor
                <rect x="22" y="24" width="36" height="38" rx="4" fill="#c8a020"/>
                <rect x="22" y="24" width="5"  height="38" rx="3" fill="#a07010"/>
                <ellipse cx="40" cy="24" rx="18" ry="4" fill="#b89010"/>
                <ellipse cx="40" cy="42" rx="10" ry="16" fill="#3b2314" opacity="0.5" transform="rotate(-15 40 42)"/>
                <line x1="40" y1="28" x2="40" y2="58" stroke="#c8a020" stroke-width="1.5"/>
            </svg>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"><span class="sidebar-icon">📖</span> Dashboard</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.buku') ? 'active' : '' }}">
                <a href="{{ route('admin.buku') }}"><span class="sidebar-icon">📚</span> Kelola Buku</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.kategori') ? 'active' : '' }}">
                <a href="{{ route('admin.kategori') }}"><span class="sidebar-icon">📚</span> Kelola Kategori</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.pengguna') ? 'active' : '' }}">
                <a href="{{ route('admin.pengguna') }}"><span class="sidebar-icon">📚</span> Kelola Pengguna</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.petugas') ? 'active' : '' }}">
                <a href="{{ route('admin.petugas') }}"><span class="sidebar-icon">📚</span> Kelola Petugas</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.ulasan') ? 'active' : '' }}">
                <a href="{{ route('admin.ulasan') }}"><span class="sidebar-icon">📚</span> Kelola Ulasan</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.peminjaman') ? 'active' : '' }}">
                <a href="{{ route('admin.peminjaman') }}"><span class="sidebar-icon">📚</span> Kelola Data Peminjaman</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.pengembalian') ? 'active' : '' }}">
                <a href="{{ route('admin.pengembalian') }}"><span class="sidebar-icon">📚</span> Kelola Data Pengembalian</a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <a href="{{ route('admin.laporan') }}"><span class="sidebar-icon">📄</span> Laporan</a>
            </li>
        </ul>
    </div>

    {{-- Main Content --}}
    <div class="admin-main">

        {{-- Navbar --}}
        <div class="admin-navbar">
            <div class="admin-search-wrap">
                <span class="admin-search-icon">🔍</span>
                <input type="text" placeholder="Cari...." class="admin-search">
            </div>
            <div class="admin-navbar-right">
                <div class="admin-profile">
                    <div class="admin-avatar">
                        <svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="12" r="7" fill="#888"/>
                            <ellipse cx="16" cy="28" rx="12" ry="7" fill="#888"/>
                        </svg>
                    </div>
                    <a href="{{ route('admin.akun') }}" class="btn-dashboard">{{ session('admin_name', 'Admin') }}</a>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Log Out</button>
                </form>
            </div>
        </div>

        {{-- Stats --}}
        <div class="admin-stats">
            <div class="stat-card">
                <p class="stat-label">Jumlah Buku</p>
                <div class="stat-bottom">
                    <span class="stat-icon">📖</span>
                    <span class="stat-number">{{ $jumlahBuku }}</span>
                </div>
            </div>
            <div class="stat-card">
                <p class="stat-label">Buku Di Pinjam</p>
                <div class="stat-bottom">
                    <span class="stat-icon">📖</span>
                    <span class="stat-number">{{ $bukuDipinjam }}</span>
                </div>
            </div>
            <div class="stat-card">
                <p class="stat-label">Buku Tersedia</p>
                <div class="stat-bottom">
                    <span class="stat-icon">📖</span>
                    <span class="stat-number">{{ $bukuTersedia }}</span>
                </div>
            </div>
            <div class="stat-card">
                <p class="stat-label">Buku Terlambat</p>
                <div class="stat-bottom">
                    <span class="stat-icon">📖</span>
                    <span class="stat-number">{{ $bukuTerlambat }}</span>
                </div>
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="admin-aktivitas">
            <h3 class="aktivitas-title">Aktivitas Terbaru</h3>
            <div class="aktivitas-list">
                @forelse($aktivitas as $item)
                <div class="aktivitas-item">
                    <div class="aktivitas-icon-wrap">
                        @if($item['type'] === 'pinjam')
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" stroke="#c8a020" stroke-width="2"/>
                                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="#c8a020" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        @elseif($item['type'] === 'kembali')
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 12a8 8 0 1 0 8-8" stroke="#c8a020" stroke-width="2" stroke-linecap="round"/>
                                <path d="M4 6v6h6" stroke="#c8a020" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        @elseif($item['type'] === 'user')
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="10" cy="8" r="4" stroke="#c8a020" stroke-width="2"/>
                                <path d="M2 20c0-4 3.6-7 8-7" stroke="#c8a020" stroke-width="2" stroke-linecap="round"/>
                                <path d="M19 12v6M16 15h6" stroke="#c8a020" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        @else
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z" stroke="#c8a020" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        @endif
                    </div>
                    <div class="aktivitas-info">
                        <p class="aktivitas-text">{{ $item['teks'] }}</p>
                        <p class="aktivitas-sub">"{{ $item['sub'] }}"</p>
                    </div>
                    <span class="aktivitas-time">{{ $item['waktu'] }}</span>
                </div>
                @empty
                <p style="color:#c8b89a; text-align:center; padding:20px;">Belum ada aktivitas</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

</body>
</html>