@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@section('content')

<div class="detail-page">

    {{-- Tombol Kembali --}}
    <a href="javascript:history.back()" class="detail-back">
        <span class="back-arrow">&#8592;</span> Kembali
    </a>

    {{-- Card Utama --}}
    <div class="detail-card">

        {{-- Cover Buku --}}
        <div class="detail-cover-wrap" style="background:{{ $buku['color'] }}">
            <img src="{{ $buku['cover'] }}" alt="{{ $buku['judul'] }}" class="detail-cover-img">
        </div>

        {{-- Info + Ulasan --}}
        <div class="detail-right">

            {{-- Info Box --}}
            <div class="detail-info-box">
                <p><strong>Judul:</strong> {{ $buku['judul'] }}</p>
                <p><strong>Penulis:</strong> {{ $buku['penulis'] }}</p>
                <p><strong>Tahun Terbit:</strong> {{ $buku['tahun'] }}</p>
                <p><strong>Sinopsis:</strong><br>{{ $buku['sinopsis'] }}</p>
                <p class="detail-status">
                    <strong>Status:</strong>
                    <span class="{{ $buku['status'] === 'Tersedia' ? 'status-tersedia' : 'status-dipinjam' }}">
                        ({{ $buku['status'] }})
                    </span>
                </p>

                @if($buku['status'] === 'Tersedia')
                <a href="{{ route('buku.pinjam', $buku['id']) }}" class="btn-pinjam-detail">
                    Pinjam
                </a>
                @else
                <button class="btn-pinjam-detail disabled" disabled>Tidak Tersedia</button>
                @endif
            </div>

            {{-- Ulasan Box --}}
            <div class="detail-ulasan-box">
                <a href="{{ route('buku.ulasan', $buku['id']) }}" class="btn-selengkapnya">selanjutnya</a>

                @foreach($buku['ulasan'] as $u)
                <div class="ulasan-item">
                    <div class="ulasan-header">
                        <div class="ulasan-avatar">&#128100;</div>
                        <div>
                            <p class="ulasan-nama">{{ $u['nama'] }}</p>
                            <div class="ulasan-bintang">
                                @for($i = 0; $i < $u['bintang']; $i++)
                                    <span>&#9733;</span>
                                @endfor
                                @for($i = $u['bintang']; $i < 5; $i++)
                                    <span class="bintang-kosong">&#9733;</span>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <div class="ulasan-teks-box">
                        <p>{{ $u['teks'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</div>

{{-- Modal Konfirmasi --}}
<div class="modal-overlay" id="modalPinjam">
    <div class="modal-box">
        <div class="modal-icon">📚</div>
        <h3 class="modal-title">Konfirmasi Peminjaman</h3>
        <p class="modal-desc" id="modalDesc">Apakah Anda ingin meminjam buku ini?</p>
        <div class="modal-actions">
            <button class="modal-btn cancel" onclick="closeModal()">Batal</button>
            <button class="modal-btn confirm" id="confirmBtn">Ya, Pinjam</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('public/js/detail.js') }}"></script>
@endpush