<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - LenteraPustaka</title>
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
            <li class="sidebar-item {{ request()->is('dashboard-petugas') ? 'active' : '' }}">
                <a href="{{ url('/dashboard-petugas') }}">Dashboard</a>
            </li>
            <li class="sidebar-item {{ request()->is('petugas/buku') ? 'active' : '' }}">
                <a href="{{ url('/petugas/buku') }}">Kelola Buku</a>
            </li>
            <li class="sidebar-item {{ request()->is('petugas/peminjaman') ? 'active' : '' }}">
                <a href="{{ url('/petugas/peminjaman') }}">Kelola Peminjaman</a>
            </li>
            <li class="sidebar-item {{ request()->is('petugas/pengembalian') ? 'active' : '' }}">
                <a href="{{ url('/petugas/pengembalian') }}">Kelola Pengembalian</a>
            </li>
            <li class="sidebar-item {{ request()->is('petugas/laporan') ? 'active' : '' }}">
                <a href="{{ url('/petugas/laporan') }}">Laporan</a>
            </li>
        </ul>
    </div>

    {{-- Main --}}
    <div class="admin-main">

        {{-- Navbar --}}
        <div class="admin-navbar">
            <div class="admin-search-wrap">
                <span class="admin-search-icon">🔍</span>
                <input type="text" placeholder="Cari...." class="admin-search" id="searchBuku">
            </div>
            <div class="admin-navbar-right">
                <div class="admin-profile">
                    <div class="admin-avatar">
                        <svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="12" r="7" fill="#888"/>
                            <ellipse cx="16" cy="28" rx="12" ry="7" fill="#888"/>
                        </svg>
                    </div>
                    <a href="{{ route('petugas.akun') }}" class="btn-dashboard">{{ session('petugas_name', 'Petugas') }}</a>
                </div>
                <form method="POST" action="{{ route('petugas.logout') }}">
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
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#6b3f1d',
                    background: '#f8f3eb'
                });
            </script>
            @endif

            <div class="kb-header">
                <button class="btn-tambah" onclick="bukaTambah()">+ Tambah Buku</button>
            </div>

            <table class="kb-table" id="tableBuku">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Sinopsis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $index => $b)
                    <tr class="kb-row">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($b->cover)
                                <img style="width:52px; height:70px; object-fit:cover; border-radius:4px; border:1px solid #e0d8cc;" src="{{ asset($b->cover) }}" alt="Cover">
                                
                            @else
                                <div style="width:52px; height:70px; border-radius:4px; border:1px dashed #c8b89a;
                                            display:flex; align-items:center; justify-content:center;
                                            font-size:10px; color:#aaa; text-align:center;">
                                    No Cover
                                </div>
                            @endif
                        </td>
                        <td>{{ $b->judul }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->tahun }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>{{ ucfirst($b->genre) }}</td>
                        <td class="kb-sinopsis">{{ $b->sinopsis }}</td>
                        <td>
                            <div class="kb-aksi">
                                <button class="btn-edit" onclick="bukaEdit(
                                    {{ $b->id }},
                                    '{{ addslashes($b->judul) }}',
                                    '{{ addslashes($b->penulis) }}',
                                    '{{ $b->tahun }}',
                                    '{{ $b->stok }}',
                                    '{{ $b->genre }}',
                                    '{{ addslashes($b->sinopsis) }}',
                                    '{{ $b->cover }}'
                                )">Edit</button>

                                {{-- Form hapus per baris --}}
                                <form id="formHapus{{ $b->id }}"
                                      action="{{ url('/petugas/buku/' . $b->id . '/hapus') }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    <button type="button"
                                            class="btn-hapus"
                                            onclick="bukaModalHapus({{ $b->id }})">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="kb-empty">Belum ada data buku</td>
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
        <h3 class="popup-title">Tambah Buku</h3>
        <form method="POST" action="{{ route('admin.buku.tambah') }}" enctype="multipart/form-data">
            @csrf
            <div class="popup-field">
                <label>Cover Buku</label>
                <div id="tambahCoverPreview" style="margin-bottom:8px;"></div>
                <input type="file" name="cover" class="popup-input" accept="image/*">
                <small style="color:#aaa;">Kosongkan jika tidak ingin mengganti cover</small>
            </div>
            <div class="popup-field">
                <label>Judul</label>
                <input type="text" name="judul" class="popup-input" required>
            </div>
            <div class="popup-field">
                <label>Penulis</label>
                <input type="text" name="penulis" class="popup-input" required>
            </div>
            <div class="popup-row">
                <div class="popup-field">
                    <label>Tahun</label>
                    <input type="number" name="tahun" class="popup-input" required>
                </div>
                <div class="popup-field">
                    <label>Stok</label>
                    <input type="number" name="stok" class="popup-input" required>
                </div>
            </div>
            <div class="popup-field">
                <label>Kategori</label>
                <select name="genre" class="popup-input">
                    <option value="romantis">Romantis</option>
                    <option value="fiksi">Fiksi</option>
                    <option value="fantasy">Fantasy</option>
                    <option value="sejarah">Sejarah</option>
                </select>
            </div>
            <div class="popup-field">
                <label>Sinopsis</label>
                <textarea name="sinopsis" class="popup-input popup-textarea"></textarea>
            </div>
            <div class="popup-actions">
                <button type="button" onclick="tutupTambah()" class="btn-batal">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Edit --}}
<div id="popupEdit" class="popup-overlay" style="display:none;">
    <div class="popup-box">
        <h3 class="popup-title">Edit Buku</h3>
        <form method="POST" id="formEdit" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="popup-field">
                <label>Cover Buku</label>
                <div id="editCoverPreview" style="margin-bottom:8px;"></div>
                <input type="file" name="cover" id="editCoverFile" class="popup-input" accept="image/*">
                <small style="color:#aaa;">Kosongkan jika tidak ingin mengganti cover</small>
            </div>
            <div class="popup-field">
                <label>Judul</label>
                <input type="text" name="judul" id="editJudul" class="popup-input" required>
            </div>
            <div class="popup-field">
                <label>Penulis</label>
                <input type="text" name="penulis" id="editPenulis" class="popup-input" required>
            </div>
            <div class="popup-row">
                <div class="popup-field">
                    <label>Tahun</label>
                    <input type="number" name="tahun" id="editTahun" class="popup-input" required>
                </div>
                <div class="popup-field">
                    <label>Stok</label>
                    <input type="number" name="stok" id="editStok" class="popup-input" required>
                </div>
            </div>
            <div class="popup-field">
                <label>Kategori</label>
                <select name="genre" id="editGenre" class="popup-input">
                    <option value="romantis">Romantis</option>
                    <option value="fiksi">Fiksi</option>
                    <option value="fantasy">Fantasy</option>
                    <option value="sejarah">Sejarah</option>
                </select>
            </div>
            <div class="popup-field">
                <label>Sinopsis</label>
                <textarea name="sinopsis" id="editSinopsis" class="popup-input popup-textarea"></textarea>
            </div>
            <div class="popup-actions">
                <button type="button" onclick="tutupEdit()" class="btn-batal">Batal</button>
                <button type="submit" class="btn-simpan">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
let bukuDihapusId = null;

function bukaModalHapus(id) {
    bukuDihapusId = id;
    document.getElementById('modalHapus').style.display = 'flex';
}

function tutupModalHapus() {
    document.getElementById('modalHapus').style.display = 'none';
    bukuDihapusId = null;
}

function konfirmasiHapus() {
    if (bukuDihapusId) {
        document.getElementById('formHapus' + bukuDihapusId).submit();
    }
}

document.getElementById('modalHapus').addEventListener('click', function(e) {
    if (e.target === this) tutupModalHapus();
});

function bukaTambah() {
    document.getElementById('popupTambah').style.display = 'flex';
}
function tutupTambah() {
    document.getElementById('popupTambah').style.display = 'none';
}

function bukaEdit(id, judul, penulis, tahun, stok, genre, sinopsis, cover) {
    document.getElementById('editJudul').value    = judul;
    document.getElementById('editPenulis').value  = penulis;
    document.getElementById('editTahun').value    = tahun;
    document.getElementById('editStok').value     = stok;
    document.getElementById('editGenre').value    = genre;
    document.getElementById('editSinopsis').value = sinopsis;
    document.getElementById('formEdit').action    = '/admin/buku/' + id;

    const preview = document.getElementById('editCoverPreview');
    preview.innerHTML = cover
        ? `<img src="/storage/${cover}" style="width:52px;height:70px;object-fit:cover;border-radius:4px;border:1px solid #e0d8cc;">`
        : '<span style="font-size:11px;color:#aaa;">Belum ada cover</span>';

    document.getElementById('popupEdit').style.display = 'flex';
}
function tutupEdit() {
    document.getElementById('popupEdit').style.display = 'none';
}

document.getElementById('searchBuku').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.kb-row').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>

</body>
</html>