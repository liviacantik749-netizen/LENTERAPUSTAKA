@extends('layouts.appp')

@section('content')

{{-- Notifikasi Pending --}}
@if(session('warning'))
<div style="background:#fff3cd; color:#856404; padding:12px 24px; text-align:center; font-weight:600; font-size:14px;">
    ⚠️ {{ session('warning') }}
</div>
@endif

{{-- ===== HERO ===== --}}
<section id="homee" class="hero">
    <div class="hero-text">
        <h1>SELAMAT DATANG<br>DI LENTERAPUSTAKA</h1>
        <p>Selamat datang di Perpustakaan Digital kami. Temukan ribuan koleksi buku, pengetahuan, dan inspirasi hanya dalam satu tempat. Mulai perjalanan belajarmu sekarang!</p>
        <a href="#katalog" class="btn-cta">Jelajahi Koleksi</a>
    </div>

    <div class="hero-image">
    <img src="{{ asset('image/perpustakaan.jpg') }}" alt="Perpustakaan">
</div>
</section>

{{-- ===== BESTSELLERS ===== --}}
<section id="katalog" class="bestsellers">
    <h2>buku bestsellers</h2>
    <p class="subtitle">Temukan buku yang anda suka dan jelajahi dunia melalui tiap halaman</p>

    <div class="books-grid">
        @foreach($bestsellers as $book)
        <div class="book-card">
            <div class="book-cover">
                <img src="{{ $book['cover'] }}" alt="{{ $book['judul'] }}">
            </div>
            <div class="book-title">{{ $book['judul'] }}</div>
            <div class="book-genre">{{ $book['genre'] }}</div>
            <div class="book-actions-wrap">
                <a href="{{ route('buku.detail', $book['id']) }}" class="btn-detail">Pinjam</a>
                <button class="btn-fav-katalog {{ in_array($book['id'], session('favorite_ids', [])) ? 'active' : '' }}"
                    onclick="toggleFav(this, {{ $book['id'] }})">
                    {{ in_array($book['id'], session('favorite_ids', [])) ? '♥' : '♡' }}
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- ===== STATS SECTION ===== --}}
<section class="stats-section">
    <div class="stats-grid">
        <a href="{{ route('riwayat.pinjam') }}" class="stat-card">
            <p class="stat-label">Riwayat Peminjaman</p>
            <div class="stat-bottom">
                <span class="stat-number">{{ $riwayatPeminjaman }}</span>
                <div class="stat-icon-circle">&#x1F504;</div>
            </div>
        </a>

        <a href="{{ route('riwayat.kembali') }}" class="stat-card">
            <p class="stat-label">Riwayat Pengembalian</p>
            <div class="stat-bottom">
                <span class="stat-number">{{ $riwayatPengembalian }}</span>
                <div class="stat-icon-circle">&#x1F504;</div>
            </div>
        </a>

        <div class="stats-row-bottom">
            <a href="{{ route('favorit') }}" class="stat-card">
                <p class="stat-label">Koleksi Favorit Anda</p>
                <div class="stat-bottom">
                    <span class="stat-number">{{ $koleksiFavorit }}</span>
                    <div class="stat-icon-circle">&#9825;</div>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- ===== KATALOG SECTION ===== --}}
<section id="about" class="katalog-section">
    <h2 class="katalog-title">Katalog Buku</h2>

    {{-- Filter Genre --}}
    <div class="genre-filter">
        <button class="genre-btn active" onclick="filterBooks('all')">Semua</button>
        <button class="genre-btn" onclick="filterBooks('fiksi')">Fiksi</button>
        <button class="genre-btn" onclick="filterBooks('romantis')">Romantis</button>
        <button class="genre-btn" onclick="filterBooks('fantasy')">Fantasy</button>
        <button class="genre-btn" onclick="filterBooks('sejarah')">Sejarah</button>
    </div>

    {{-- Grid Buku --}}
    <div class="katalog-grid" id="katalogGrid">
        @php
        $katalogBuku = [
            ['id'=>1,  'judul'=>'Cantik Itu Luka',        'genre'=>'Romantis',           'genre_slug'=>'romantis', 'cover'=>asset('image/Cantik Itu Luka _ Eka Kurniawan ₊⊹.jpg')],
            ['id'=>2,  'judul'=>'Eccenteisian',           'genre'=>'Romantis',           'genre_slug'=>'romantis', 'cover'=>asset('image/EccedentesiasT.jpg')],
            ['id'=>3,  'judul'=>'Laskar Pelangi',         'genre'=>'Fiksi',              'genre_slug'=>'fiksi',    'cover'=>asset('image/Laskar Pelangi Design_ Andreas Kusumahadi.jpg')],
            ['id'=>4,  'judul'=>'Ceros dan Batozar',      'genre'=>'Fantasy',            'genre_slug'=>'fantasy',  'cover'=>asset('image/Ceros dan Batozar.jpg')],
            ['id'=>5,  'judul'=>'Dilan 1990',             'genre'=>'romantis',           'genre_slug'=>'romantis', 'cover'=>asset('image/Dilan1990 (Dilan1).jpg')],
            ['id'=>6,  'judul'=>'Panggilku Kartini Saja', 'genre'=>'Sejarah',            'genre_slug'=>'sejarah',  'cover'=>asset('image/Read a book that is by an author from Southeast….jpg')],
            ['id'=>7,  'judul'=>'Sejarah Sumatra',        'genre'=>'Sejarah',            'genre_slug'=>'sejarah',  'cover'=>asset('image/FXbuku_ Sejarah Sumatra.jpg')],
            ['id'=>8,  'judul'=>'Majapahit',              'genre'=>'Sejarah',            'genre_slug'=>'sejarah',  'cover'=>asset('image/x.jpg')],
            ['id'=>9,  'judul'=>'Dilan 1991',             'genre'=>'Romantis',           'genre_slug'=>'romantis', 'cover'=>asset('image/Gramedia Cirebon - Novel Dilan 2_Dia Adalah Dilanku Tahun 1991.jpg')],
            ['id'=>10, 'judul'=>'Milea',                  'genre'=>'Romantis',           'genre_slug'=>'romantis', 'cover'=>asset('image/Buku MILEA SUARA DARI DILAN - PIDI BAIQ.jpg')],
            ['id'=>11, 'judul'=>'Nebula',                 'genre'=>'Fantasy',            'genre_slug'=>'fantasy',  'cover'=>asset('image/GRAMEDIA MADIUN - NEBULA.jpg')],
            ['id'=>12, 'judul'=>'Comet',                  'genre'=>'Fantasy',            'genre_slug'=>'fantasy',  'cover'=>asset('image/Gramedia Malang - Comet Novels.jpg')],
            ['id'=>13, 'judul'=>'Bumi Manusia',           'genre'=>'Sejarah',            'genre_slug'=>'sejarah',  'cover'=>asset('image/bumimanusia.jpg')],
        ];
        @endphp

        @foreach($katalogBuku as $buku)
        <div class="katalog-card" data-genre="{{ $buku['genre_slug'] }}">
            <div class="katalog-cover">
                <img src="{{ $buku['cover'] }}" alt="{{ $buku['judul'] }}">
            </div>
            <div class="katalog-info">
                <p class="katalog-judul">{{ $buku['judul'] }}</p>
                <p class="katalog-genre">{{ $buku['genre'] }}</p>
            </div>
            <div class="katalog-actions">
                <button class="btn-pinjam-katalog"
                    onclick="window.location='{{ route('buku.detail', $buku['id']) }}'">
                    Pinjam
                </button>
                <button class="btn-fav-katalog {{ in_array($buku['id'], session('favorite_ids', [])) ? 'active' : '' }}"
                    onclick="toggleFav(this, {{ $buku['id'] }})">
                    {{ in_array($buku['id'], session('favorite_ids', [])) ? '♥' : '♡' }}
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- ===== KONTAK ===== --}}
<section id="kontak" class="kontak-section">
    <div class="kontak-box">
        <div class="kontak-col">
            <h3 class="kontak-heading">ALAMAT</h3>
            <ul class="kontak-list">
                <li>
                    <span class="kontak-icon">🗺</span>
                    <span>Jl. Mercedes Benz No. 220,<br>Cicadas, Gunung Putri</span>
                </li>
                <li>
                    <span class="kontak-icon">📞</span>
                    <span>085781886047</span>
                </li>
                <li>
                    <span class="kontak-icon">✉</span>
                    <span>LENTERAPUSTAKA@gmail.com</span>
                </li>
            </ul>
        </div>

        <div class="kontak-divider"></div>

        <div class="kontak-col">
            <h3 class="kontak-heading">IKUTI KAMI</h3>
            <ul class="kontak-list sosmed">
                <li>
                    <div>
                        <p class="sosmed-platform">Website</p>
                        <a href="https://www.lenterapustaka.com" target="_blank" class="sosmed-link">WWW.lenterapustaka.com</a>
                    </div>
                </li>
                <li>
                    <div>
                        <p class="sosmed-platform">Instagram</p>
                        <a href="https://instagram.com/lenterapustaka.id" target="_blank" class="sosmed-link">Lenterapustaka.id</a>
                    </div>
                </li>
                <li>
                    <div>
                        <p class="sosmed-platform">Tiktok</p>
                        <a href="https://tiktok.com/@lenterapustaka" target="_blank" class="sosmed-link">Lenterapustaka</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

<script>
function toggleFav(btn, bookId) {
    fetch('/favorit/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ book_id: bookId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.favorited) {
            btn.innerHTML = '♥';
            btn.classList.add('active');
        } else {
            btn.innerHTML = '♡';
            btn.classList.remove('active');
        }
    });
}

function filterBooks(genre) {
    const books = document.querySelectorAll('.katalog-card');
    const buttons = document.querySelectorAll('.genre-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    books.forEach(book => {
        const bookGenre = book.getAttribute('data-genre');

        if (genre === 'all' || bookGenre === genre) {
            book.style.display = "flex";   // bukan block
        } else {
            book.style.display = "none";
        }
    });

}
</script>

@endsection