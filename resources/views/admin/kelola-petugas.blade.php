<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Petugas - LenteraPustaka</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kelola-buku.css') }}">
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
                <input type="text" placeholder="Cari...." class="admin-search" id="searchPetugas">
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

        {{-- Tabel --}}
        <div class="kb-wrap">
            <table class="kb-table" id="tablePetugas">

            <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
                <button class="btn-tambah" onclick="bukaTambah()">
                    Tambah Petugas
                </button>
            </div>

                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Pengguna</th>
                        <th>Gmail</th>
                        <th>Password</th>
                        <th style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($petugas as $index => $p)
                    <tr class="kb-row">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->password }}</td>
                        <td>
                            @php $hapusUrl = route('admin.petugas.hapus', $p->id); @endphp
                            <button class="btn-hapus" onclick="bukaHapus('{{ $hapusUrl }}')">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="kb-empty">Belum ada data petugas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

{{-- Popup Tambah --}}
<div id="popupTambah" class="popup-overlay" style="display:none;">
    <div class="popup-box">
        <h3 class="popup-title">Tambah Petugas</h3>
        <form method="POST" action="{{ route('admin.petugas.tambah') }}">
            @csrf
            <div class="popup-field">
                <label>Nama</label>
                <input type="text" name="nama" class="popup-input" required>
            </div>
            <div class="popup-field">
                <label>Email</label>
                <input type="email" name="email" class="popup-input" required>
            </div>
            <div class="popup-field">
                <label>Password</label>
                <input type="text" name="password" class="popup-input" required>
            </div>
            <div class="popup-actions">
                <button type="button" onclick="tutupTambah()" class="btn-batal">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Hapus --}}
<div id="popupHapus" class="popup-overlay" style="display:none;">
    <div class="popup-hapus-box">
        <div class="popup-hapus-card">
            <p class="popup-hapus-text">Apakah Anda Yakin Ingin<br>Menghapus Petugas<br>Ini?</p>
            <div class="popup-hapus-actions">
                <form method="POST" id="formHapus">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hapus-iya">Iya</button>
                </form>
                <button class="btn-hapus-tidak" onclick="tutupHapus()">Tidak</button>
            </div>
        </div>
    </div>
</div>

{{-- Popup Berhasil --}}
@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: @json(session('success')),
        icon: 'success',
        confirmButtonText: 'OK',
        confirmButtonColor: '#6b3f1d',
        background: '#f8f3eb'
    });
</script>
@endif

<script>
function bukaTambah() { document.getElementById('popupTambah').style.display = 'flex'; }
function tutupTambah() { document.getElementById('popupTambah').style.display = 'none'; }

function bukaHapus(url) {
    document.getElementById('formHapus').action = url;
    document.getElementById('popupHapus').style.display = 'flex';
}
function tutupHapus() {
    document.getElementById('popupHapus').style.display = 'none';
}

document.getElementById('searchPetugas').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.kb-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>

</body>
</html>