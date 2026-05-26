<!DOCTYPE html>
<html lang="id">
<head>
<style>
.btn-setuju {
    padding: 7px 18px !important;
    background: #3b2314 !important;
    color: #fff !important;
    border: none !important;
    border-radius: 20px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
}
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - LenteraPustaka</title>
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
                <input type="text" placeholder="Cari...." class="admin-search" id="searchPengguna">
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
            <table class="kb-table" id="tablePengguna">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Pengguna</th>
                        <th>Gmail</th>
                        <th>Password</th>
                        <th>Alamat</th>
                        <th style="width:200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengguna as $index => $p)
                    <tr class="kb-row">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td>••••••••</td>
                        <td>{{ $p->address ?? '-' }}</td>
                        <td>
                            <div class="kb-aksi">
                                @if($p->status === 'aktif')
                                    <span class="badge-aktif">Aktif</span>
                                @else
                                    @php $setujuUrl = route('admin.pengguna.setuju', $p->id); @endphp
                                    <button class="btn-setuju" onclick="bukaSetuju('{{ $setujuUrl }}', '{{ addslashes($p->name) }}')">Setuju</button>
                                @endif
                                @php $hapusUrl = route('admin.pengguna.hapus', $p->id); @endphp
                                <button class="btn-hapus" onclick="bukaHapus('{{ $hapusUrl }}')">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="kb-empty">Belum ada data pengguna</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="kb-footer">
            </div>
        </div>
    </div>
</div>

{{-- Popup Hapus --}}
<div id="popupHapus" class="popup-overlay" style="display:none;">
    <div class="popup-hapus-box">
        <div class="popup-hapus-card">
            <p class="popup-hapus-text">Apakah Anda Yakin Ingin<br>Menghapus Pengguna<br>Ini?</p>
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

{{-- Popup Setuju --}}
<div id="popupSetuju" class="popup-overlay" style="display:none;">
    <div class="popup-hapus-box">
        <div class="popup-hapus-card">
            <div style="text-align:center; margin-bottom:16px;">
                <svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 4 L35 14 L46 11 L45 23 L56 27 L50 37 L56 47 L45 51 L46 63 L35 60 L30 70 L25 60 L14 63 L15 51 L4 47 L10 37 L4 27 L15 23 L14 11 L25 14 Z"
                        fill="none" stroke="#2a7a2a" stroke-width="2.5" transform="scale(0.85) translate(5,0)"/>
                    <polyline points="20,30 27,38 42,22"
                        stroke="#2a7a2a" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round"
                        fill="none"/>
                </svg>
            </div>
            <p class="popup-hapus-text" style="font-size:16px; font-weight:800;">SETUJUI PENGGUNA</p>
            <p id="namaSetuju" class="popup-hapus-text" style="font-weight:400; font-size:14px;"></p>
            <div class="popup-hapus-actions">
                <form method="POST" id="formSetuju">
                    @csrf
                    <button type="submit" class="btn-hapus-iya">Iya, Setuju</button>
                </form>
                <button class="btn-hapus-tidak" onclick="tutupSetuju()">Tidak</button>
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

function bukaSetuju(url, nama) {
    document.getElementById('formSetuju').action = url;
    document.getElementById('namaSetuju').innerHTML = 'Yakin Ingin Menyetujui Pengguna<br>"' + nama + '"';
    document.getElementById('popupSetuju').style.display = 'flex';
}
function tutupSetuju() {
    document.getElementById('popupSetuju').style.display = 'none';
}

document.getElementById('searchPengguna').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.kb-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    const element = document.getElementById('tablePengguna');
    const btn = document.querySelector('.btn-download');
    btn.textContent = 'Mengunduh...';
    btn.disabled = true;
    const opt = {
        margin:      0.5,
        filename:    'data-pengguna.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF:       { unit: 'in', format: 'a4', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save().then(() => {
        btn.innerHTML = '&#8659; Download PDF';
        btn.disabled = false;
    });
}
</script>

</body>
</html>