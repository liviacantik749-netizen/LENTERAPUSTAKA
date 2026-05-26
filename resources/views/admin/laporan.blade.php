<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - LenteraPustaka</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kelola-buku.css') }}">
    <style>
        .lap-tabs {
            display:flex;
            gap:10px;
            margin-bottom:35px;
            flex-wrap:wrap;
            margin-top:100px;
        }

        .lap-tab {
            padding:9px 24px;
            border-radius:20px;
            border:2px solid #3b2314;
            background:transparent;
            color:#3b2314;
            font-size:13px;
            font-weight:600;
            cursor:pointer;
            transition:background 0.2s,color 0.2s;
        }
        .lap-tab.active, .lap-tab:hover { background:#3b2314; color:#fff; }
        .lap-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:16px; }
        .lap-search-wrap { display:flex; align-items:center; background:#f3ede3; border-radius:20px; padding:7px 16px; gap:8px; min-width:220px; }
        .lap-search-wrap input { border:none; background:transparent; outline:none; font-size:13px; color:#3b2314; width:180px; }
        .btn-download { padding:10px 24px; background:#3b2314; color:#fff; border:none; border-radius:20px; font-size:13px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:8px; transition:background 0.2s; }
        .btn-download:hover { background:#2a1a0e; }
        .btn-filter { padding:8px 18px; background:#3b2314; color:#fff; border:none; border-radius:20px; font-size:13px; font-weight:600; cursor:pointer; }
        .btn-reset { padding:8px 18px; border-radius:20px; border:1.5px solid #3b2314; background:transparent; color:#3b2314; font-size:13px; font-weight:600; cursor:pointer; }
        .input-date { width:150px; padding:7px 12px; border-radius:20px; border:1px solid #c8b89a; font-size:13px; outline:none; }
        .lap-stats { display:flex; gap:14px; margin-bottom:20px; flex-wrap:wrap; }
        .lap-stat-card { background:#f8f3eb; border-radius:14px; padding:14px 22px; min-width:140px; flex:1; display:flex; flex-direction:column; gap:4px; border:1px solid #e0d8cc; }
        .lap-stat-label { font-size:12px; color:#8a7060; font-weight:500; }
        .lap-stat-number { font-size:26px; font-weight:700; color:#3b2314; }
        .badge-dipinjam  { padding:5px 14px; background:#e8a020; color:#fff; border-radius:20px; font-size:11px; font-weight:600; display:inline-block; }
        .badge-terlambat { padding:5px 14px; background:#e03030; color:#fff; border-radius:20px; font-size:11px; font-weight:600; display:inline-block; }
        .badge-selesai   { padding:5px 14px; background:#3aaa5a; color:#fff; border-radius:20px; font-size:11px; font-weight:600; display:inline-block; }
        .badge-pending   { padding:5px 14px; background:#888;    color:#fff; border-radius:20px; font-size:11px; font-weight:600; display:inline-block; }
        .lap-panel { display:none; }
        .lap-panel.active { display:block; }
        .cover-sm { width:36px; height:50px; object-fit:cover; border-radius:4px; border:1px solid #e0d8cc; }
        .cover-sm-empty { width:36px; height:50px; border-radius:4px; border:1px dashed #c8b89a; display:flex; align-items:center; justify-content:center; font-size:9px; color:#aaa; text-align:center; }
        .modal-detail-overlay { position:fixed; inset:0; background:rgba(0,0,0,0.35); display:flex; align-items:center; justify-content:center; z-index:9999; }
        .modal-detail-box { background:#e8e4de; border-radius:20px; padding:32px 36px 28px; min-width:360px; max-width:480px; width:90%; box-shadow:0 8px 32px rgba(0,0,0,0.18); text-align:center; }
        .modal-detail-title { font-size:16px; font-weight:700; color:#2a1a0e; margin-bottom:20px; }
        .modal-detail-body  { text-align:left; margin-bottom:24px; }
        .modal-detail-row   { display:flex; align-items:flex-start; margin-bottom:10px; font-size:14px; color:#2a1a0e; }
        .modal-detail-label { min-width:150px; font-weight:500; }
        .modal-detail-sep   { margin-right:8px; font-weight:500; }
        .modal-detail-value { flex:1; word-break:break-word; }
        .btn-tutup-detail { padding:9px 36px; border:2px solid #5d3d32; background:transparent; color:#5d3d32; border-radius:20px; font-size:14px; font-weight:600; cursor:pointer; }
        .btn-tutup-detail:hover { background:#5d3d32; color:#fff; }
        .btn-detail-row { padding:5px 14px; background:transparent; border:1.5px solid #3b2314; color:#3b2314; border-radius:20px; font-size:11px; font-weight:600; cursor:pointer; }
        .btn-detail-row:hover { background:#3b2314; color:#fff; }
        .filter-row { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
        .laporan-tabs{
            display:flex;
            gap:5px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }

        .lap-stats{
            margin-top:5px;
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <div class="admin-sidebar">
        <div class="sidebar-logo">
            <svg width="80" height="80" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                @for($i = 0; $i < 16; $i++)
                <line x1="40" y1="40" x2="{{ 40 + 36 * cos(deg2rad($i * 22.5)) }}" y2="{{ 40 + 36 * sin(deg2rad($i * 22.5)) }}" stroke="#c8a020" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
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
            <li class="sidebar-item active">
                <a href="{{ route('admin.laporan') }}"><span class="sidebar-icon">📄</span> Laporan</a>
            </li>
        </ul>
    </div>

    <div class="admin-main">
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

        <div class="kb-wrap">
            <div class="laporan-tabs">
                <a href="#" class="lap-tab active" onclick="gantiTab('buku', this)">
                    📚 Data Buku
                </a>

                <a href="#" class="lap-tab" onclick="gantiTab('peminjaman', this)">
                    📋 Data Peminjaman
                </a>

                <a href="#" class="lap-tab" onclick="gantiTab('pengembalian', this)">
                    🔄 Data Pengembalian
                </a>

                <a href="#" class="lap-tab" onclick="gantiTab('pengguna', this)">
                    👤 Data Pengguna
                </a>
            </div>

            {{-- PANEL BUKU --}}
            <div class="lap-panel active" id="panel-buku">
                <div class="lap-stats">
                    <div class="lap-stat-card"><span class="lap-stat-label">Total Buku</span><span class="lap-stat-number">{{ $buku->count() }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Total Stok</span><span class="lap-stat-number">{{ $buku->sum('stok') }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Jumlah Kategori</span><span class="lap-stat-number">{{ $buku->pluck('genre')->unique()->count() }}</span></div>
                </div>
                <div class="lap-header">
                    <div class="lap-search-wrap">🔍 <input type="text" placeholder="Cari buku..." id="searchBuku"></div>
                    <button type="button" class="btn-download" onclick="downloadPDF('tableBuku', 'laporan-buku.pdf')">&#8659; Download PDF</button>
                </div>
                <table class="kb-table" id="tableBuku">
                    <thead>
                        <tr><th>No</th><th>Cover</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Stok</th><th>Kategori</th><th>Sinopsis</th></tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $index => $b)
                        <tr class="kb-row buku-row">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($b->cover)
                                    <img src="{{ asset('images/' . $b->cover) }}" class="cover-sm" alt="Cover">
                                @else
                                    <div class="cover-sm-empty">No Cover</div>
                                @endif
                            </td>
                            <td>{{ $b->judul }}</td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->tahun }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>{{ ucfirst($b->genre) }}</td>
                            <td class="kb-sinopsis">{{ Str::limit($b->sinopsis, 80) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="kb-empty">Belum ada data buku</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PANEL PEMINJAMAN --}}
            <div class="lap-panel" id="panel-peminjaman">
                <div class="lap-stats">
                    <div class="lap-stat-card"><span class="lap-stat-label">Total Peminjaman</span><span class="lap-stat-number">{{ $peminjaman->count() }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Sedang Dipinjam</span><span class="lap-stat-number">{{ $peminjaman->where('status','dipinjam')->count() }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Terlambat</span><span class="lap-stat-number">{{ $peminjaman->where('status','terlambat')->count() }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Selesai</span><span class="lap-stat-number">{{ $peminjaman->where('status','selesai')->count() }}</span></div>
                </div>
                <div class="lap-header">
                    <div class="filter-row">
                        <div class="lap-search-wrap">🔍 <input type="text" placeholder="Cari peminjaman..." id="searchPeminjaman"></div>
                        <input type="date" id="tglMulaiPeminjaman" class="input-date">
                        <span style="color:#8a7060;">s/d</span>
                        <input type="date" id="tglAkhirPeminjaman" class="input-date">
                        <button type="button" class="btn-filter" onclick="filterTanggal('peminjaman')">Filter</button>
                        <button type="button" class="btn-reset" onclick="resetFilter('peminjaman')">Reset</button>
                    </div>
                    <button type="button" class="btn-download" onclick="downloadPDF('tablePeminjaman', 'laporan-peminjaman.pdf', 'landscape')">&#8659; Download PDF</button>
                </div>
                <table class="kb-table" id="tablePeminjaman">
                    <thead>
                        <tr><th>No</th><th>Nama Peminjam</th><th>Email</th><th>No Telp</th><th>Buku</th><th>Tgl. Pinjam</th><th>Tgl. Kembali</th><th>Status</th><th>Detail</th></tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $index => $p)
                        <tr class="kb-row peminjaman-row">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->user->email ?? '-' }}</td>
                            <td>{{ $p->no_telp ?? '-' }}</td>
                            <td>{{ $p->buku->judul ?? '-' }}</td>
                            <td data-tgl="{{ $p->tgl_pinjam->format('Y-m-d') }}">{{ $p->tgl_pinjam->format('d M Y') }}</td>
                            <td data-tgl="{{ $p->tgl_kembali->format('Y-m-d') }}">{{ $p->tgl_kembali->format('d M Y') }}</td>
                            <td>
                                @php
                                    $badgeClass = match($p->status) {
                                        'dipinjam'  => 'badge-dipinjam',
                                        'terlambat' => 'badge-terlambat',
                                        'selesai'   => 'badge-selesai',
                                        default     => 'badge-pending',
                                    };
                                @endphp
                                <span class="{{ $badgeClass }}">{{ ucfirst($p->status) }}</span>
                            </td>
                            <td>
                                <button type="button" class="btn-detail-row" onclick="bukaDetailPeminjaman(
                                    '{{ addslashes($p->user->name ?? '-') }}',
                                    '{{ addslashes($p->user->email ?? '-') }}',
                                    '{{ $p->no_telp ?? '-' }}',
                                    '{{ addslashes($p->alamat ?? '-') }}',
                                    '{{ $p->tgl_pinjam->format('d M Y') }}',
                                    '{{ $p->tgl_kembali->format('d M Y') }}',
                                    '{{ addslashes($p->buku->judul ?? '-') }}',
                                    '{{ ucfirst($p->status) }}'
                                )">Lihat</button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="kb-empty">Belum ada data peminjaman</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PANEL PENGEMBALIAN --}}
            <div class="lap-panel" id="panel-pengembalian">
                <div class="lap-stats">
                    <div class="lap-stat-card"><span class="lap-stat-label">Total Pengembalian</span><span class="lap-stat-number">{{ $pengembalian->count() }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Tepat Waktu</span><span class="lap-stat-number">{{ $pengembalian->where('status','selesai')->count() }}</span></div>
                    <div class="lap-stat-card"><span class="lap-stat-label">Terlambat</span><span class="lap-stat-number">{{ $pengembalian->where('status','terlambat')->count() }}</span></div>
                    <div class="lap-stat-card">
                        <span class="lap-stat-label">Total Denda</span>
                        <span class="lap-stat-number" style="font-size:16px;">
                            Rp {{ number_format($pengembalian->sum(fn($p) => (int) str_replace(['Rp ','.'], '', $p->denda ?? '0')), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="lap-header">
                    <div class="filter-row">
                        <div class="lap-search-wrap">🔍 <input type="text" placeholder="Cari pengembalian..." id="searchPengembalian"></div>
                        <input type="date" id="tglMulaiPengembalian" class="input-date">
                        <span style="color:#8a7060;">s/d</span>
                        <input type="date" id="tglAkhirPengembalian" class="input-date">
                        <button type="button" class="btn-filter" onclick="filterTanggal('pengembalian')">Filter</button>
                        <button type="button" class="btn-reset" onclick="resetFilter('pengembalian')">Reset</button>
                    </div>
                    <button type="button" class="btn-download" onclick="downloadPDF('tablePengembalian', 'laporan-pengembalian.pdf', 'landscape')">&#8659; Download PDF</button>
                </div>
                <table class="kb-table" id="tablePengembalian">
                    <thead>
                        <tr><th>No</th><th>Nama Peminjam</th><th>Email</th><th>Buku</th><th>Tgl. Pinjam</th><th>Tgl. Harus Kembali</th><th>Tgl. Dikembalikan</th><th>Denda</th><th>Status</th><th>Detail</th></tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalian as $index => $p)
                        <tr class="kb-row pengembalian-row">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->user->email ?? '-' }}</td>
                            <td>{{ $p->buku->judul ?? '-' }}</td>
                            <td data-tgl="{{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') : '' }}">
                                {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}
                            </td>
                            <td data-tgl="{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}">
                                {{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') : '-' }}
                            </td>
                            <td data-tgl="{{ $p->tgl_dikembalikan ? \Carbon\Carbon::parse($p->tgl_dikembalikan)->format('Y-m-d') : '' }}">
                                {{ $p->tgl_dikembalikan ? \Carbon\Carbon::parse($p->tgl_dikembalikan)->format('d M Y') : '-' }}
                            </td>
                            <td>{{ $p->denda ?? 'Rp 0' }}</td>
                            <td>
                                @php
                                    $badgeClass = match($p->status) {
                                        'selesai'   => 'badge-selesai',
                                        'terlambat' => 'badge-terlambat',
                                        default     => 'badge-pending',
                                    };
                                @endphp
                                <span class="{{ $badgeClass }}">{{ ucfirst($p->status ?? 'proses') }}</span>
                            </td>
                            <td>
                                <button type="button" class="btn-detail-row" onclick="bukaDetailPengembalian(
                                    '{{ addslashes($p->user->name ?? '-') }}',
                                    '{{ addslashes($p->user->email ?? '-') }}',
                                    '{{ addslashes($p->buku->judul ?? '-') }}',
                                    '{{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}',
                                    '{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') : '-' }}',
                                    '{{ $p->tgl_dikembalikan ? \Carbon\Carbon::parse($p->tgl_dikembalikan)->format('d M Y') : '-' }}',
                                    '{{ addslashes($p->denda ?? 'Rp 0') }}',
                                    '{{ ucfirst($p->status ?? 'proses') }}'
                                )">Lihat</button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="10" class="kb-empty">Belum ada data pengembalian</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- PANEL PENGGUNA --}}
            <div class="lap-panel" id="panel-pengguna">
                <h2>Jumlah Pengguna: {{ $pengguna->count() }}</h2>
                <div class="lap-stats">
                    <div class="lap-stat-card">
                        <span class="lap-stat-label">Total Pengguna</span>
                        <span class="lap-stat-number">{{ $pengguna->count() }}</span>
                    </div>

                    <div class="lap-stat-card">
                        <span class="lap-stat-label">Pengguna Aktif</span>
                        <span class="lap-stat-number">{{ $pengguna->count() }}</span>
                    </div>
                </div>

                <div class="lap-header">
                    <div class="filter-row">
                        <div class="lap-search-wrap">
                            🔍
                            <input type="text" placeholder="Cari pengguna..." id="searchPengguna">
                        </div>

                        <input type="date" id="tglMulaiPengguna" class="input-date">
                        <span style="color:#8a7060;">s/d</span>
                        <input type="date" id="tglAkhirPengguna" class="input-date">

                        <button type="button"
                                class="btn-filter"
                                onclick="filterTanggalPengguna()">
                            Filter
                        </button>

                        <button type="button"
                                class="btn-reset"
                                onclick="resetFilterPengguna()">
                            Reset
                        </button>
                    </div>

                    <button type="button"
                            class="btn-download"
                            onclick="downloadPDF('tablePengguna','laporan-pengguna.pdf')">
                        &#8659; Download PDF
                    </button>
                </div>

                <table class="kb-table" id="tablePengguna">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengguna as $index => $u)
                        <tr class="kb-row pengguna-row">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->address ?? '-' }}</td>
                            <td data-tgl="{{ $u->created_at->format('Y-m-d') }}">
                                {{ $u->created_at->format('d M Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="kb-empty">
                                Belum ada data pengguna
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Peminjaman --}}
<div id="modalPeminjaman" class="modal-detail-overlay" style="display:none;" onclick="tutupModal('modalPeminjaman', event)">
    <div class="modal-detail-box">
        <h3 class="modal-detail-title">DETAIL PEMINJAMAN</h3>
        <div class="modal-detail-body">
            <div class="modal-detail-row"><span class="modal-detail-label">Nama Peminjam</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-nama"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Email</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-email"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">No Telp</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-telp"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Alamat</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-alamat"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Buku</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-buku"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Tgl. Peminjaman</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-tgl-pinjam"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Tgl. Pengembalian</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-tgl-kembali"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Status</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mp-status"></span></div>
        </div>
        <button class="btn-tutup-detail" onclick="document.getElementById('modalPeminjaman').style.display='none'">Tutup</button>
    </div>
</div>

{{-- Modal Pengembalian --}}
<div id="modalPengembalian" class="modal-detail-overlay" style="display:none;" onclick="tutupModal('modalPengembalian', event)">
    <div class="modal-detail-box">
        <h3 class="modal-detail-title">DETAIL PENGEMBALIAN</h3>
        <div class="modal-detail-body">
            <div class="modal-detail-row"><span class="modal-detail-label">Nama Peminjam</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-nama"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Email</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-email"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Buku</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-buku"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Tgl. Peminjaman</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-tgl-pinjam"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Harus Kembali</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-tgl-kembali"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Dikembalikan</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-tgl-dikembalikan"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Denda</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-denda"></span></div>
            <div class="modal-detail-row"><span class="modal-detail-label">Status</span><span class="modal-detail-sep">:</span><span class="modal-detail-value" id="mn-status"></span></div>
        </div>
        <button class="btn-tutup-detail" onclick="document.getElementById('modalPengembalian').style.display='none'">Tutup</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function gantiTab(nama, el) {
    document.querySelectorAll('.lap-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.lap-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('panel-' + nama).classList.add('active');
    el.classList.add('active');
}

function buatSearch(inputId, rowClass) {
    const el = document.getElementById(inputId);
    if (!el) return;
    el.addEventListener('input', function() {
        const kw = this.value.toLowerCase();
        document.querySelectorAll('.' + rowClass).forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(kw) ? '' : 'none';
        });
    });
}
buatSearch('searchBuku', 'buku-row');
buatSearch('searchPeminjaman', 'peminjaman-row');
buatSearch('searchPengembalian', 'pengembalian-row');
buatSearch('searchPengguna', 'pengguna-row');

function downloadPDF(tableId, filename, orientation = 'portrait') {
    const el  = document.getElementById(tableId);
    const btn = el.closest('.lap-panel').querySelector('.btn-download');
    btn.textContent = 'Mengunduh...';
    btn.disabled = true;
    html2pdf().set({
        margin: 0.5, filename: filename,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation }
    }).from(el).save().then(() => {
        btn.innerHTML = '&#8659; Download PDF';
        btn.disabled = false;
    });
}

function bukaDetailPeminjaman(nama, email, telp, alamat, tglPinjam, tglKembali, buku, status) {
    document.getElementById('mp-nama').textContent        = nama;
    document.getElementById('mp-email').textContent       = email;
    document.getElementById('mp-telp').textContent        = telp;
    document.getElementById('mp-alamat').textContent      = alamat;
    document.getElementById('mp-buku').textContent        = buku;
    document.getElementById('mp-tgl-pinjam').textContent  = tglPinjam;
    document.getElementById('mp-tgl-kembali').textContent = tglKembali;
    document.getElementById('mp-status').textContent      = status;
    document.getElementById('modalPeminjaman').style.display = 'flex';
}

function bukaDetailPengembalian(nama, email, buku, tglPinjam, tglKembali, tglDikembalikan, denda, status) {
    document.getElementById('mn-nama').textContent             = nama;
    document.getElementById('mn-email').textContent            = email;
    document.getElementById('mn-buku').textContent             = buku;
    document.getElementById('mn-tgl-pinjam').textContent       = tglPinjam;
    document.getElementById('mn-tgl-kembali').textContent      = tglKembali;
    document.getElementById('mn-tgl-dikembalikan').textContent = tglDikembalikan;
    document.getElementById('mn-denda').textContent            = denda;
    document.getElementById('mn-status').textContent           = status;
    document.getElementById('modalPengembalian').style.display = 'flex';
}

function tutupModal(id, event) {
    if (event.target === document.getElementById(id)) {
        document.getElementById(id).style.display = 'none';
    }
}

function filterTanggal(panel) {
    const isPeminjaman = panel === 'peminjaman';
    const mulaiVal = document.getElementById(isPeminjaman ? 'tglMulaiPeminjaman' : 'tglMulaiPengembalian').value;
    const akhirVal = document.getElementById(isPeminjaman ? 'tglAkhirPeminjaman' : 'tglAkhirPengembalian').value;

    if (!mulaiVal || !akhirVal) {
        alert('Pilih tanggal mulai dan akhir terlebih dahulu!');
        return;
    }

    const tglMulai = new Date(mulaiVal);
    const tglAkhir = new Date(akhirVal);
    tglAkhir.setHours(23, 59, 59);

    const rowClass   = isPeminjaman ? 'peminjaman-row' : 'pengembalian-row';
    const kolomIndex = isPeminjaman ? 5 : 4; // index kolom Tgl. Pinjam (mulai dari 0)

    document.querySelectorAll('.' + rowClass).forEach(row => {
        const tglCell = row.querySelectorAll('td')[kolomIndex];
        if (!tglCell) return;

        // Ambil dari data-tgl format YYYY-MM-DD
        const tglStr = tglCell.getAttribute('data-tgl');
        if (!tglStr) { row.style.display = ''; return; }

        const tglRow = new Date(tglStr);
        row.style.display = (tglRow >= tglMulai && tglRow <= tglAkhir) ? '' : 'none';
    });
}

function resetFilter(panel) {
    const isPeminjaman = panel === 'peminjaman';
    document.getElementById(isPeminjaman ? 'tglMulaiPeminjaman' : 'tglMulaiPengembalian').value = '';
    document.getElementById(isPeminjaman ? 'tglAkhirPeminjaman' : 'tglAkhirPengembalian').value = '';
    document.querySelectorAll(isPeminjaman ? '.peminjaman-row' : '.pengembalian-row').forEach(r => r.style.display = '');
}

function filterTanggalPengguna() {

    const mulai = document.getElementById('tglMulaiPengguna').value;
    const akhir = document.getElementById('tglAkhirPengguna').value;

    if (!mulai || !akhir) {
        alert('Pilih tanggal terlebih dahulu');
        return;
    }

    const tglMulai = new Date(mulai);
    const tglAkhir = new Date(akhir);
    tglAkhir.setHours(23,59,59);

    document.querySelectorAll('.pengguna-row').forEach(row => {

        const tgl = row.querySelectorAll('td')[4]
                      .getAttribute('data-tgl');

        const tanggalUser = new Date(tgl);

        row.style.display =
            (tanggalUser >= tglMulai && tanggalUser <= tglAkhir)
            ? ''
            : 'none';
    });
}

function resetFilterPengguna() {

    document.getElementById('tglMulaiPengguna').value = '';
    document.getElementById('tglAkhirPengguna').value = '';

    document.querySelectorAll('.pengguna-row').forEach(row => {
        row.style.display = '';
    });
}
</script>
</body>
</html>