<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - LenteraPustaka</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tambah-buku.css') }}">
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
                    <a href="{{ route('admin.akun') }}" class="btn-dashboard">{{ session('admin_name', 'Admin') }}</a>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Log Out</button>
                </form>
            </div>
        </div>

        {{-- Form --}}
        <div class="tb-wrap">
            <div class="tb-header">
                <a href="{{ route('admin.buku') }}" class="tb-back">&#8592; Kembali</a>
            </div>

            <form method="POST" action="{{ route('admin.buku.tambah') }}" enctype="multipart/form-data">
                @csrf
                <div class="tb-card">
                    <div class="tb-left">
                        <div class="tb-field">
                            <label>Judul Buku</label>
                            <input type="text" name="judul" class="tb-input" value="{{ old('judul') }}" required>
                        </div>
                        <div class="tb-field">
                            <label>Penulis</label>
                            <input type="text" name="penulis" class="tb-input" value="{{ old('penulis') }}" required>
                        </div>
                        <div class="tb-row">
                            <div class="tb-field">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="tb-input" value="{{ old('tahun') }}" required>
                            </div>
                            <div class="tb-field">
                                <label>Stok</label>
                                <input type="number" name="stok" class="tb-input" value="{{ old('stok') }}" required>
                            </div>
                        </div>
                        <div class="tb-field">
                            <label>Kategori</label>
                            <select name="genre" class="tb-input">
                                <option value="romantis">Romantis</option>
                                <option value="fiksi">Fiksi</option>
                                <option value="fantasy">Fantasy</option>
                                <option value="sejarah">Sejarah</option>
                            </select>
                        </div>
                        <div class="tb-field">
                            <label>Sinopsis</label>
                            <textarea name="sinopsis" class="tb-input tb-textarea">{{ old('sinopsis') }}</textarea>
                        </div>
                    </div>

                    <div class="tb-right">
                        <div class="tb-field">
                            <label>Sampul Buku</label>
                            <div class="tb-cover-wrap" onclick="document.getElementById('coverInput').click()">
                                <img id="coverPreview" src="" alt="" style="display:none; width:100%; height:100%; object-fit:cover; border-radius:8px;">
                                <div id="coverPlaceholder" class="tb-cover-placeholder">
                                    <span>+</span>
                                    <p>Upload Sampul</p>
                                </div>
                            </div>
                            <input type="file" id="coverInput" name="cover" accept="image/*" style="display:none" onchange="previewCover(event)">
                        </div>
                        <button type="submit" class="btn-selesai">SELESAI</button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
function previewCover(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('coverPreview').src = e.target.result;
            document.getElementById('coverPreview').style.display = 'block';
            document.getElementById('coverPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}
</script>

</body>
</html>