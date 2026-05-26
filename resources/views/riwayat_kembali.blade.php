@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">

<div class="riwayat-page">
    <div class="riwayat-container">
        <h2 class="riwayat-title">RIWAYAT PENGEMBALIAN</h2>

        <div class="riwayat-search-wrap">
            <input type="text" id="searchRiwayat" placeholder="Cari Buku" class="riwayat-search">
            <span class="riwayat-search-icon">&#128269;</span>
        </div>

        <div class="riwayat-wrapper">
            <div class="riwayat-list" id="riwayatList">
                @if(count($riwayat) === 0)
                    <div class="riwayat-kosong">
                        <p>Belum ada riwayat pengembalian.</p>
                    </div>
                @else
                    @foreach($riwayat as $item)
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
                            <span class="status-badge status-selesai"
                                onclick="showDetail(
                                    '{{ $item['judul'] }}',
                                    '{{ $item['tanggal'] }}',
                                    '{{ $item['tgl_kembali'] ?? '-' }}',
                                    '{{ $item['cover'] }}',
                                    '{{ $item['penulis'] }}'
                                )">
                                Selesai
                            </span>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>

            {{-- Panel Detail --}}
            <div class="detail-panel" id="detailPanel" style="display:none;">
                <div class="detail-panel-title">DETAIL PENGEMBALIAN</div>
                <div class="detail-panel-body">
                    <table class="detail-table">
                        <tr><td>Judul buku</td><td>: <span id="dpJudul">-</span></td></tr>
                        <tr><td>Tanggal peminjaman</td><td>: <span id="dpTglPinjam">-</span></td></tr>
                        <tr><td>Tanggal pengembalian</td><td>: <span id="dpTglKembali">-</span></td></tr>
                        <tr><td>Status</td><td>: <span style="color:green;">Selesai</span></td></tr>
                    </table>
                </div>
                <a href="{{ route('homee') }}" class="btn-pinjam-lagi">Pinjam Buku Lagi</a>
            </div>
        </div>
    </div>
</div>

<script>
function showDetail(judul, tglPinjam, tglKembali, cover, penulis) {
    document.getElementById('dpJudul').textContent      = judul;
    document.getElementById('dpTglPinjam').textContent  = tglPinjam;
    document.getElementById('dpTglKembali').textContent = tglKembali;
    document.getElementById('detailPanel').style.display = 'block';
}

document.getElementById('searchRiwayat').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.riwayat-card').forEach(card => {
        card.style.display = card.dataset.judul.includes(keyword) ? 'flex' : 'none';
    });
});
</script>

@endsection