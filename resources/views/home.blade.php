@extends('layouts.app')

@section('content')

{{-- ===== HERO ===== --}}
<section id="home" class="hero">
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
            </div>
        </div>
        @endforeach
    </div>
</section>
    
{{-- ===== ABOUT ===== --}}
<section id="about" class="about-section">
    <div class="about-wrapper">
        <div class="about-image-side">
        <img src="{{ asset("image\It's Book Lovers Day! 📚 From the scent of a rare….jpg") }}" alt="People holding books" class="about-img">
        </div>
        <div class="about-content-side">
            <h2 class="about-title">ABOUT AS</h2>
            <div class="about-text-box">
                <p>Perpustakaan kami merupakan tempat yang menyediakan berbagai koleksi buku untuk menambah wawasan, pengetahuan, dan inspirasi. Kami berkomitmen untuk meningkatkan minat baca serta menciptakan lingkungan yang nyaman dan tenang bagi pengunjung dalam belajar, membaca, dan mencari informasi.</p>
            </div>
        </div>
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

@endsection