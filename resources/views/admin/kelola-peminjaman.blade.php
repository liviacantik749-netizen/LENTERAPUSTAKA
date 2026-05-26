<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - LenteraPustaka</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kelola-buku.css') }}">
    <style>
        .badge-dipinjam  { padding:7px 18px; background:#e8a020; color:#fff; border-radius:20px; font-size:12px; font-weight:600; display:inline-block; cursor:pointer; }
        .badge-terlambat { padding:7px 18px; background:#e03030; color:#fff; border-radius:20px; font-size:12px; font-weight:600; display:inline-block; cursor:pointer; }
        .badge-selesai   { padding:7px 18px; background:#3aaa5a; color:#fff; border-radius:20px; font-size:12px; font-weight:600; display:inline-block; cursor:pointer; }
        .btn-setuju-pinjam {
            padding: 7px 18px;
            background: #3b2314;
            color: #fff;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-setuju-pinjam:hover { background: #2a1a0e; }
        .modal-detail-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-detail-box {
            background: #e8e4de;
            border-radius: 20px;
            padding: 32px 36px 28px;
            min-width: 360px;
            max-width: 460px;
            width: 90%;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            text-align: center;
        }
        .modal-detail-title { font-size:16px; font-weight:700; color:#2a1a0e; margin-bottom:20px; letter-spacing:0.5px; }
        .modal-detail-body { text-align:left; margin-bottom:24px; }
        .modal-detail-row { display:flex; align-items:flex-start; margin-bottom:10px; font-size:14px; color:#2a1a0e; }
        .modal-detail-label { min-width:140px; font-weight:500; }
        .modal-detail-sep { margin-right:8px; font-weight:500; }
        .modal-detail-value { flex:1; word-break:break-word; }
        .btn-tutup-detail {
            padding: 9px 36px;
            border: 2px solid #5d3d32;
            background: transparent;
            color: #5d3d32;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .btn-tutup-detail:hover { background: #5d3d32; color: #fff; }
        .btn-download {
            padding: 10px 24px;
            background: #3b2314;
            color: #fff;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-download:hover { background: #2a1a0e; }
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
                <input type="text" placeholder="Cari...." class="admin-search" id="searchPeminjaman">
            </div>
            <div class="admin-navbar-right">
                <div class="admin-profile">
                    <div class="admin-avatar">
                        <svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="12" r="7" fill="#888"/>
                            <ellipse cx="16" cy="28" rx="12" ry="7" fill="#888"/>
                        </svg>
                    </div>
                    <a href="{{ route('petugas.akun') }}" class="btn-dashboard">{{ session('admin_name', 'Petugas') }}</a>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Log Out</button>
                </form>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="kb-wrap">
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

            <table class="kb-table" id="tablePeminjaman">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Nama Peminjam</th>
                        <th>Email</th>
                        <th>No Telp</th>
                        <th>Alamat</th>
                        <th>Tgl. Peminjaman & Pengembalian</th>
                        <th>Buku</th>
                        <th style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $p)
                    <tr class="kb-row">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->user->name ?? '-' }}</td>
                        <td>{{ $p->user->email ?? '-' }}</td>
                        <td>{{ $p->no_telp ?? '-' }}</td>
                        <td>{{ $p->alamat ?? '-' }}</td>
                        <td>
                            {{ $p->tgl_pinjam->format('d M Y') }}<br>
                            <small>{{ $p->tgl_kembali->format('d M Y') }}</small>
                        </td>
                        <td>{{ $p->buku->judul ?? '-' }}</td>
                        <td>
                            @if($p->status === 'pending')
                                @php $setujuUrl = route('admin.peminjaman.setuju', $p->id); @endphp
                                <button class="btn-setuju-pinjam" onclick="bukaSetuju('{{ $setujuUrl }}')">Setuju</button>
                            @elseif(in_array($p->status, ['dipinjam','terlambat','selesai']))
                                @php
                                    $badgeClass = match($p->status) {
                                        'dipinjam'  => 'badge-dipinjam',
                                        'terlambat' => 'badge-terlambat',
                                        'selesai'   => 'badge-selesai',
                                    };
                                    $badgeLabel = ucfirst($p->status);
                                @endphp
                                <span class="{{ $badgeClass }}"
                                    data-nama="{{ $p->user->name ?? '' }}"
                                    data-email="{{ $p->user->email ?? '' }}"
                                    data-telp="{{ $p->no_telp ?? '' }}"
                                    data-alamat="{{ $p->alamat ?? '' }}"
                                    data-tgl-pinjam="{{ $p->tgl_pinjam->format('d M Y') }}"
                                    data-tgl-kembali="{{ $p->tgl_kembali->format('d M Y') }}"
                                    data-buku="{{ $p->buku->judul ?? '' }}"
                                    data-aksi="{{ $badgeLabel }}"
                                    onclick="bukaDetailDari(this)">{{ $badgeLabel }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="kb-empty">Belum ada data peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Popup Setuju --}}
<div id="popupSetuju" class="popup-overlay" style="display:none;">
    <div class="popup-hapus-box">
        <div class="popup-hapus-card">
            <p class="popup-hapus-text">Apakah Anda Yakin Ingin<br>Menyetujui Peminjaman<br>Ini?</p>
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

{{-- Modal Detail --}}
<div id="modalDetail" class="modal-detail-overlay" style="display:none;" onclick="tutupDetail(event)">
    <div class="modal-detail-box">
        <h3 class="modal-detail-title">DETAIL PEMINJAMAN</h3>
        <div class="modal-detail-body">
            <div class="modal-detail-row">
                <span class="modal-detail-label">Nama Peminjam</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-nama"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">Email</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-email"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">No Telp</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-telp"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">Alamat</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-alamat"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">Tgl. Peminjaman</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-tgl-pinjam"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">Tgl. Pengembalian</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-tgl-kembali"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">Buku</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-buku"></span>
            </div>
            <div class="modal-detail-row">
                <span class="modal-detail-label">Status</span>
                <span class="modal-detail-sep">:</span>
                <span class="modal-detail-value" id="det-aksi"></span>
            </div>
        </div>
        <button class="btn-tutup-detail" onclick="tutupDetail()">Tutup</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function bukaSetuju(url) {
    document.getElementById('formSetuju').action = url;
    document.getElementById('popupSetuju').style.display = 'flex';
}
function tutupSetuju() {
    document.getElementById('popupSetuju').style.display = 'none';
}
function bukaDetailDari(el) {
    document.getElementById('det-nama').textContent        = el.dataset.nama;
    document.getElementById('det-email').textContent       = el.dataset.email;
    document.getElementById('det-telp').textContent        = el.dataset.telp;
    document.getElementById('det-alamat').textContent      = el.dataset.alamat;
    document.getElementById('det-tgl-pinjam').textContent  = el.dataset.tglPinjam;
    document.getElementById('det-tgl-kembali').textContent = el.dataset.tglKembali;
    document.getElementById('det-buku').textContent        = el.dataset.buku;
    document.getElementById('det-aksi').textContent        = el.dataset.aksi;
    document.getElementById('modalDetail').style.display   = 'flex';
}
function tutupDetail(event) {
    if (!event || event.target === document.getElementById('modalDetail')) {
        document.getElementById('modalDetail').style.display = 'none';
    }
}
function downloadPDF() {
    const element = document.getElementById('tablePeminjaman');
    const btn = document.querySelector('.btn-download');
    btn.textContent = 'Mengunduh...';
    btn.disabled = true;
    html2pdf().set({
        margin:      0.5,
        filename:    'data-peminjaman.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF:       { unit: 'in', format: 'a4', orientation: 'landscape' }
    }).from(element).save().then(() => {
        btn.innerHTML = '&#8659; Download PDF';
        btn.disabled = false;
    });
}
document.getElementById('searchPeminjaman').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.kb-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>

</body>
</html>