<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Admin - LenteraPustaka</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kelola-buku.css') }}">
    <style>
        .akun-admin-wrap {
            margin: 16px auto 28px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 600px;
            width: 100%;
            padding: 0 28px;
        }
        .akun-admin-header {
            background: #3b2314;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .akun-admin-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #c8a020;
            color: #fff;
            font-size: 30px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .akun-admin-nama { font-size: 20px; font-weight: 700; color: #fff; margin: 0 0 4px; }
        .akun-admin-email { font-size: 13px; color: #c8b89a; margin: 0; }
        .akun-admin-card {
            background: #ede8e0;
            border-radius: 16px;
            padding: 24px;
            border: 2px solid #c8b89a;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .akun-admin-card-title { font-size: 16px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .akun-admin-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .akun-admin-table tr td { padding: 8px 0; }
        .akun-admin-table tr td:first-child { width: 120px; color: #888; }
        .akun-form-group { display: flex; flex-direction: column; gap: 6px; }
        .akun-form-group label { font-size: 13px; color: #555; font-weight: 600; }
        .akun-input {
            padding: 10px 14px;
            border-radius: 8px;
            border: 1.5px solid #c8b89a;
            background: #f5f0eb;
            font-size: 14px;
            color: #333;
            outline: none;
        }
        .btn-edit-akun {
            padding: 10px 24px;
            background: #3b2314;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            align-self: flex-start;
        }
        .btn-simpan-akun {
            padding: 10px 24px;
            background: #3b2314;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .popup-edit-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .popup-edit-box {
            background: #ede8e0;
            border-radius: 16px;
            padding: 30px;
            width: 460px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .popup-edit-title { font-size: 18px; font-weight: 700; color: #3b2314; margin: 0; }
        .popup-edit-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; }
        .btn-batal-edit {
            padding: 10px 24px;
            background: #c8c0b4;
            color: #555;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .akun-success { color: #3aaa5a; font-size: 13px; font-weight: 600; }
        .akun-error { color: #e03030; font-size: 13px; font-weight: 600; }
    </style>
</head>
<body>

<div class="admin-wrapper">

    {{-- Sidebar --}}
    <div class="admin-sidebar">
        <div class="sidebar-logo">
            <svg width="80" height="80" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                @for($i = 0; $i < 16; $i++)
                <line x1="40" y1="40"
                    x2="{{ 40 + 36 * cos(deg2rad($i * 22.5)) }}"
                    y2="{{ 40 + 36 * sin(deg2rad($i * 22.5)) }}"
                    stroke="#c8a020" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
                @endfor
                <rect x="22" y="24" width="36" height="38" rx="4" fill="#c8a020"/>
                <rect x="22" y="24" width="5" height="38" rx="3" fill="#a07010"/>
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

    {{-- Main --}}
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
                    <span class="admin-name">{{ session('admin_name', 'Admin') }}</span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Log Out</button>
                </form>
            </div>
        </div>


        <div class="akun-admin-wrap">

            {{-- Header --}}
            <div class="akun-admin-header">
                <div class="akun-admin-avatar">
                    {{ strtoupper(substr(session('admin_name', 'A'), 0, 1)) }}
                </div>
                <div>
                    <h2 class="akun-admin-nama">{{ session('admin_name', 'Admin') }}</h2>
                    <p class="akun-admin-email">{{ session('admin_email', '-') }}</p>
                    <p class="akun-admin-password">{{ session('admin_password', '-') }}</p>
                </div>
            </div>

            {{-- Info --}}
            <div class="akun-admin-card">
                <h3 class="akun-admin-card-title">Informasi Akun</h3>
                @if(session('success'))
                    <p class="akun-success">✅ {{ session('success') }}</p>
                @endif
                <table class="akun-admin-table">
                    <tr><td>Nama</td><td>: {{ session('admin_name', '-') }}</td></tr>
                    <tr><td>Email</td><td>: {{ session('admin_email', '-') }}</td></tr>
                    <tr><td>Password</td><td>: {{ session('admin_password', '-') }}</td></tr>
                </table>
                <button class="btn-edit-akun" onclick="bukaEdit()">Edit Profil</button>
            </div>

        </div>
    </div>
</div>

{{-- Popup Edit --}}
<div id="popupEdit" class="popup-edit-overlay" style="display:none;">
    <div class="popup-edit-box">
        <h3 class="popup-edit-title">Edit Profil Admin</h3>
        <form method="POST" action="{{ route('admin.akun.update') }}">
            @csrf
            <div class="akun-form-group" style="margin-bottom:12px;">
                <label>Nama</label>
                <input type="text" name="name" class="akun-input" value="{{ session('admin_name', '') }}" required>
            </div>
            <div class="akun-form-group" style="margin-bottom:12px;">
                <label>Email</label>
                <input type="email" name="email" class="akun-input" value="{{ session('admin_email', '') }}" required>
            </div>
            <div class="akun-form-group" style="margin-bottom:12px;">
                <label>Password</label>
                <input type="text" name="password" class="akun-input" value="{{ session('admin_password', '') }}" required>
            </div>
            <div class="popup-edit-actions">
                <button type="button" onclick="tutupEdit()" class="btn-batal-edit">Batal</button>
                <button type="submit" class="btn-simpan-akun">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaEdit() { document.getElementById('popupEdit').style.display = 'flex'; }
function tutupEdit() { document.getElementById('popupEdit').style.display = 'none'; }
</script>

</body>
</html>