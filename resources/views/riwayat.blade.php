@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">

<style>
.btn-modal-ya {
    pointer-events: auto !important;
    z-index: 99999 !important;
    position: relative !important;
    cursor: pointer !important;
}
</style>

<div class="riwayat-page">

    <div class="riwayat-container">
        <h2 class="riwayat-title">RIWAYAT PEMINJAMAN</h2>

        {{-- Search --}}
        <div class="riwayat-search-wrap">
            <input type="text" id="searchRiwayat" placeholder="Cari Buku" class="riwayat-search">
            <span class="riwayat-search-icon">&#128269;</span>
        </div>

        <div class="riwayat-wrapper">
            {{-- List --}}
            <div class="riwayat-list" id="riwayatList">
                @forelse($riwayat as $item)
                <div class="riwayat-card" data-judul="{{ strtolower($item['judul']) }}">
                    <div class="riwayat-cover">
                        <img src="{{ $item['cover'] }}" alt="{{ $item['judul'] }}">
                    </div>
                    <div class="riwayat-info">
                        <p class="riwayat-judul">{{ $item['judul'] }}</p>
                        <p class="riwayat-penulis">{{ $item['penulis'] }}</p>
                    </div>
                    <div class="riwayat-tanggal">{{ $item['tanggal'] }}</div>
                    <div class="riwayat-status">
                        <span class="status-badge status-{{ strtolower($item['status']) }}"
                            onclick="showDetail(
                                '{{ $item['judul'] }}',
                                '{{ $item['tanggal'] }}',
                                '{{ $item['tgl_kembali'] ?? '-' }}',
                                '{{ $item['status'] }}',
                                '{{ $item['cover'] }}',
                                '{{ $item['penulis'] }}'
                            )">
                            {{ $item['status'] }}
                        </span>
                    </div>
                </div>
                @empty
                @if(count($riwayat) === 0)
                    <div class="riwayat-kosong">
                        <p>Belum ada riwayat peminjaman.</p>
                    </div>
                @else
                    @foreach($riwayat as $item)
                    {{-- card riwayat seperti biasa --}}
                    @endforeach
                @endif
                @endforelse
            </div>

            {{-- Panel Detail --}}
            <div class="detail-panel" id="detailPanel" style="display:none;">
                <div class="detail-panel-title">DETAIL PEMINJAMAN</div>
                <div class="detail-panel-body">
                    <table class="detail-table">
                        <tr><td>Judul buku</td><td>: <span id="dpJudul">-</span></td></tr>
                        <tr><td>Tanggal peminjaman</td><td>: <span id="dpTglPinjam">-</span></td></tr>
                        <tr><td>Tanggal pengembalian</td><td>: <span id="dpTglKembali">-</span></td></tr>
                        <tr><td>Status</td><td>: <span id="dpStatus">-</span></td></tr>
                    </table>
                </div>
                <button class="btn-kembalikan" id="btnKembalikan">Kembalikan Buku</button>
                <a href="{{ route('homee') }}" class="btn-pinjam-lagi" id="btnPinjamLagi">Pinjam Buku</a>
            </div>
        </div>

    </div>

    {{-- Modal Kembalikan Buku --}}
    <div class="modal-kembalikan" id="modalKembalikan" style="display:none;">
        <div class="modal-kembalikan-box">
            <div class="modal-kembalikan-header">
                <h3>KEMBALIKAN BUKU</h3>
                <button class="modal-close" onclick="tutupModal()">&#10005;</button>
            </div>
            <div class="modal-kembalikan-body">
                <div class="modal-buku-info">
                    <img id="mkCover" src="" alt="" class="modal-cover-img">
                    <div>
                        <p id="mkJudul" class="modal-buku-judul"></p>
                        <p id="mkPenulis" class="modal-buku-penulis"></p>
                    </div>
                </div>
                <table class="modal-detail-table">
                    <tr><td>Tanggal Peminjaman</td><td>: <span id="mkTglPinjam">-</span></td></tr>
                    <tr><td>Batas Pengembalian</td><td>: <span id="mkTglKembali">-</span></td></tr>
                    <tr><td>Denda</td><td>: <span id="mkDenda">Rp 0</span></td></tr>
                </table>
                <p class="modal-pertanyaan">Apakah Anda Yakin Ingin Mengembalikan Buku Ini?</p>
                <div class="modal-kembalikan-actions">
                    <button class="btn-modal-batal" onclick="tutupModal()">Batal</button>
                    <button class="btn-modal-ya" onclick="konfirmasiKembali()">Ya, Kembalikan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentCard = null;

function showDetail(judul, tglPinjam, tglKembali, status, cover, penulis) {
    document.getElementById('dpJudul').textContent      = judul;
    document.getElementById('dpTglPinjam').textContent  = tglPinjam;
    document.getElementById('dpTglKembali').textContent = tglKembali;
    document.getElementById('dpStatus').textContent     = status;

    const panel         = document.getElementById('detailPanel');
    const btnKembalikan = document.getElementById('btnKembalikan');
    const btnPinjamLagi = document.getElementById('btnPinjamLagi');

    panel.style.display = 'block';

    if (status === 'Dipinjam' || status === 'Terlambat') {
        btnKembalikan.style.display = 'block';
        btnPinjamLagi.style.display = 'none';

        btnKembalikan.onclick = function() {
            document.getElementById('mkJudul').textContent    = judul;
            document.getElementById('mkPenulis').textContent  = penulis;
            document.getElementById('mkCover').src            = cover;
            document.getElementById('mkTglPinjam').textContent  = tglPinjam;
            document.getElementById('mkTglKembali').textContent = tglKembali;
            document.getElementById('mkDenda').textContent    = status === 'Terlambat' ? 'Rp 5.000' : 'Rp 0';
            document.getElementById('modalKembalikan').style.display = 'flex';
        };
    } else {
        btnKembalikan.style.display = 'none';
        btnPinjamLagi.style.display = 'block';
    }
}

function tutupModal() {
    document.getElementById('modalKembalikan').style.display = 'none';
}

function konfirmasiKembali() {
    const judul      = document.getElementById('mkJudul').textContent;
    const penulis    = document.getElementById('mkPenulis').textContent;
    const cover      = document.getElementById('mkCover').src;
    const tglPinjam  = document.getElementById('mkTglPinjam').textContent;
    const tglKembali = document.getElementById('mkTglKembali').textContent;
    const denda      = document.getElementById('mkDenda').textContent;

    fetch('/kembali/simpan', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ judul, penulis, cover, tgl_pinjam: tglPinjam, tgl_kembali: tglKembali, denda })
    })
    .then(res => res.json())
    .then(data => {
        window.location.href = '/buku/' + data.id + '/berhasil-kembali';
    });
}

document.getElementById('searchRiwayat').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.riwayat-card').forEach(card => {
        card.style.display = card.dataset.judul.includes(keyword) ? 'flex' : 'none';
    });
});
</script>

@endsection