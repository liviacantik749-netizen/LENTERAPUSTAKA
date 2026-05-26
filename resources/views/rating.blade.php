@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/rating.css') }}">

<div class="rating-page">

    <div class="rating-container">

        {{-- Header --}}
        <div class="rating-header">
            <a href="{{ url()->previous() }}" class="rating-back">&#8592; Kembali</a>
            <div class="rating-header-text">
                <h2 class="rating-title">BERIKAN ULASANMU</h2>
                <p class="rating-subtitle">BERIKAN ULASAN DAN RATTING MU KEPADA BUKU INI</p>
            </div>
        </div>

        {{-- Info Buku --}}
        <div class="rating-buku-card">
            <div class="rating-buku-cover">
                <img src="{{ $item['cover'] }}" alt="{{ $item['judul'] }}">
            </div>
            <div class="rating-buku-info">
                <p class="rating-buku-judul">{{ $item['judul'] }}</p>
                <p class="rating-buku-penulis">{{ $item['penulis'] }}</p>
            </div>
            <div class="rating-buku-divider"></div>
            <div class="rating-buku-meta">
                <div class="rating-meta-item">
                    <span class="rating-meta-icon">&#128197;</span>
                    <div>
                        <p class="rating-meta-label">Tanggal Dikembalikan</p>
                        <p class="rating-meta-value">{{ $item['tanggal_kembali'] }}</p>
                    </div>
                </div>
                <div class="rating-meta-item">
                    <span class="rating-meta-icon">&#9989;</span>
                    <div>
                        <p class="rating-meta-label">Status</p>
                        <p class="rating-meta-value">{{ $item['status'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rating & Ulasan --}}
        <div class="rating-row">
            <div class="rating-box">
                <p class="rating-box-title">Beri Rating</p>
                <div class="rating-stars" id="ratingStars">
                    @for($i = 1; $i <= 5; $i++)
                    <span class="star" data-value="{{ $i }}">&#9733;</span>
                    @endfor
                </div>
                <input type="hidden" id="ratingValue" value="0">
            </div>
            <div class="rating-box ulasan-box">
                <p class="rating-box-title">Tulis Ulasan Anda</p>
                <textarea class="rating-textarea" id="ulasanText" placeholder="Tulis ulasan kamu di sini..."></textarea>
            </div>
        </div>

        {{-- Rekomendasi, Kondisi, Upload --}}
        <div class="rating-row">
            <div class="rating-box">
                <p class="rating-box-title">Rekomendasi</p>
                <label class="rating-check-label">
                    <input type="checkbox" id="chkTidak" onchange="uncheckOther('chkTidak','chkIya')"> Tidak
                </label>
                <label class="rating-check-label">
                    <input type="checkbox" id="chkIya" onchange="uncheckOther('chkIya','chkTidak')"> Ya, Saya Rekomendasi
                </label>
            </div>
            <div class="rating-box">
                <p class="rating-box-title">Kondisi Buku</p>
                <label class="rating-check-label">
                    <input type="checkbox" id="chkBaik" onchange="uncheckOther('chkBaik','chkRusak')"> Baik
                </label>
                <label class="rating-check-label">
                    <input type="checkbox" id="chkRusak" onchange="uncheckOther('chkRusak','chkBaik')"> Rusak
                </label>
            </div>
            <div class="rating-box upload-box">
                <p class="rating-box-title">Upload Foto <span class="opsional">(Opsional)</span></p>
                <label class="upload-area" for="uploadFoto">
                    <span class="upload-plus">+</span>
                    <input type="file" id="uploadFoto" accept="image/*" style="display:none">
                </label>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="rating-actions">
            <button class="btn-kirim" onclick="kirimUlasan()">Kirim Ulasan</button>
            <button class="btn-batal" onclick="window.history.back()">Batal</button>
        </div>

    </div>
</div>

{{-- Popup Berhasil --}}
<div class="popup-overlay" id="popupBerhasil" style="display:none;">
    <div class="popup-box">
        <p class="popup-msg">✅ Ulasan Berhasil Dikirim!</p>
        <button class="btn-popup-ok" onclick="document.getElementById('popupBerhasil').style.display='none'; window.location='{{ route('riwayat.pinjam') }}'">Ok</button>
    </div>
</div>

<script>
// Bintang rating
const stars = document.querySelectorAll('.star');
let selectedRating = 0;

stars.forEach(star => {
    star.addEventListener('mouseover', function() {
        highlightStars(this.dataset.value);
    });
    star.addEventListener('mouseout', function() {
        highlightStars(selectedRating);
    });
    star.addEventListener('click', function() {
        selectedRating = this.dataset.value;
        document.getElementById('ratingValue').value = selectedRating;
        highlightStars(selectedRating);
    });
});

function highlightStars(val) {
    stars.forEach(s => {
        s.classList.toggle('active', s.dataset.value <= val);
    });
}

// Checkbox exclusive
function uncheckOther(checkId, otherId) {
    if (document.getElementById(checkId).checked) {
        document.getElementById(otherId).checked = false;
    }
}

function kirimUlasan() {
    if (selectedRating === 0) {
        alert('Berikan rating dulu ya!');
        return;
    }

    fetch('/rating/simpan', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            book_id: {{ $item['id'] }},
            rating: selectedRating,
            ulasan: document.getElementById('ulasanText').value
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('popupBerhasil').style.display = 'flex';
    });
}

</script>

@endsection