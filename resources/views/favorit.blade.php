@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/favorit.css') }}">

<div class="favorit-page">

    <div class="favorit-container">

        <h2 class="favorit-title">KOLEKSI FAVORITE</h2>

        {{-- Search --}}
        <div class="favorit-search-wrap">
            <input type="text" id="searchFavorit" placeholder="Cari Buku Favorite" class="favorit-search">
            <span class="favorit-search-icon">&#128269;</span>
        </div>

        {{-- Grid --}}
        <div class="favorit-grid" id="favoritGrid">
            @foreach($favorit as $buku)
            <div class="favorit-card" data-judul="{{ strtolower($buku['judul']) }}">
                <div class="favorit-cover-wrap" style="background: {{ $buku['color'] }}">
                    <img src="{{ $buku['cover'] }}" alt="{{ $buku['judul'] }}" class="favorit-cover-img">
                </div>
                <div class="favorit-info">
                    <p class="favorit-judul">{{ $buku['judul'] }}</p>
                    <p class="favorit-penulis">{{ $buku['penulis'] }}</p>
                    <div class="favorit-bintang">
                        @for($i = 0; $i < $buku['bintang']; $i++)
                            <span>&#9733;</span>
                        @endfor
                        @for($i = $buku['bintang']; $i < 5; $i++)
                            <span class="bintang-kosong">&#9733;</span>
                        @endfor
                    </div>
                    <div class="favorit-actions">
                        <a href="{{ route('buku.detail', $buku['id']) }}" class="btn-favorit-detail">Detail</a>
                        <button class="btn-favorit-hapus" onclick="hapusFavorit(this, {{ $buku['id'] }})">Hapus</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="hapus-overlay" id="hapusOverlay" style="display:none;">
    <div class="hapus-page">
        <p class="hapus-breadcrumb">HAPUS BUKU FAVORITE</p>
        <a href="#" class="hapus-back" onclick="tutupHapus(); return false;">
            <span>&#8592;</span> Kembali
        </a>
        <div class="hapus-card">
            <p class="hapus-pertanyaan">Apakah Anda Yakin Ingin<br>Menghapus Buku<br>Favorite Anda</p>
            <div class="hapus-actions">
                <button class="btn-hapus-iya" onclick="konfirmasiHapus()">Iya</button>
                <button class="btn-hapus-tidak" onclick="tutupHapus()">Tidak</button>
            </div>
        </div>
    </div>
</div>

{{-- Popup Berhasil Dihapus --}}
<div class="popup-hapus-overlay" id="popupHapus" style="display:none;">
    <div class="popup-hapus-box">
        <p class="popup-hapus-msg">Buku Berhasil Dihapus!</p>
        <button class="btn-popup-hapus-ok" onclick="selesaiHapus()">Ok</button>
    </div>
</div>

<script>
let cardToDelete = null;
let idToDelete = null;

function hapusFavorit(btn, bookId) {
    cardToDelete = btn.closest('.favorit-card');
    idToDelete = bookId;
    document.getElementById('hapusOverlay').style.display = 'flex';
}

function tutupHapus() {
    document.getElementById('hapusOverlay').style.display = 'none';
    cardToDelete = null;
    idToDelete = null;
}

function konfirmasiHapus() {
    fetch('/favorit/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ book_id: idToDelete })
    })
    .then(res => res.json())
    .then(() => {
        document.getElementById('hapusOverlay').style.display = 'none';
        document.getElementById('popupHapus').style.display = 'flex';
    });
}

function selesaiHapus() {
    if (cardToDelete) {
        cardToDelete.style.opacity = '0';
        cardToDelete.style.transform = 'scale(0.9)';
        setTimeout(() => {
            cardToDelete.remove();
            cardToDelete = null;
        }, 300);
    }
    document.getElementById('popupHapus').style.display = 'none';
}

document.getElementById('searchFavorit').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.favorit-card').forEach(card => {
        card.style.display = card.dataset.judul.includes(keyword) ? 'flex' : 'none';
    });
});
</script>

@endsection