<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ulasan - LenteraPustaka</title>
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
                <input type="text" placeholder="Cari...." class="admin-search" id="searchUlasan">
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
            <table class="kb-table" id="tableUlasan">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Buku</th>
                        <th>Pengguna</th>
                        <th style="width:140px">Rating</th>
                        <th>Ulasan</th>
                        <th style="width:100px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ulasan as $index => $u)
                    <tr class="kb-row">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                @if($u->buku && $u->buku->cover)
                                <img src="{{ asset($u->buku->cover) }}" alt="" style="width:40px; height:55px; object-fit:cover; border-radius:4px;">
                                @endif
                                <div>
                                    <p style="font-weight:700; margin:0;">{{ $u->buku->judul ?? '-' }}</p>
                                    <p style="font-size:12px; color:#888; margin:0;">{{ $u->buku->penulis ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <svg width="28" height="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="14" cy="14" r="14" fill="#ddd"/>
                                    <circle cx="14" cy="11" r="5" fill="#aaa"/>
                                    <ellipse cx="14" cy="24" rx="9" ry="6" fill="#aaa"/>
                                </svg>
                                <div>
                                    <p style="font-weight:600; margin:0; font-size:13px;">{{ $u->user->name ?? '-' }}</p>
                                    <p style="font-size:11px; color:#888; margin:0;">{{ $u->user->email ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display:flex; gap:2px;">
                                @for($i = 1; $i <= 5; $i++)
                                <span style="color: {{ $i <= $u->rating ? '#f5c518' : '#ddd' }}; font-size:18px;">★</span>
                                @endfor
                            </div>
                        </td>
                        <td style="font-size:13px; color:#555;">{{ $u->ulasan ?? '-' }}</td>
                        <td>
                            @php $hapusUrl = route('admin.ulasan.hapus', $u->id); @endphp
                            <button class="btn-hapus" onclick="bukaHapus('{{ $hapusUrl }}')">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="kb-empty">Belum ada data ulasan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Popup Hapus --}}
<div id="popupHapus" class="popup-overlay" style="display:none;">
    <div class="popup-hapus-box">
        <div class="popup-hapus-card">
            <p class="popup-hapus-text">Apakah Anda Yakin Ingin<br>Menghapus Ulasan<br>Ini?</p>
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
function bukaHapus(url) {
    document.getElementById('formHapus').action = url;
    document.getElementById('popupHapus').style.display = 'flex';
}
function tutupHapus() {
    document.getElementById('popupHapus').style.display = 'none';
}

document.getElementById('searchUlasan').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.kb-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>

</body>
</html>