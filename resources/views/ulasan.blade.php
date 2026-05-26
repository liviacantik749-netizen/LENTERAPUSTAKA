@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ulasan.css') }}">

@section('content')

<div class="ulasan-page">

    {{-- Breadcrumb --}}
    <p class="ulasan-breadcrumb">SELANJUTNYA</p>

    {{-- Tombol Kembali --}}
    <a href="{{ route('buku.detail', $buku['id']) }}" class="ulasan-back">
        <span>&#8592;</span> Kembali
    </a>

    {{-- Card Utama --}}
    <div class="ulasan-main-card">

        {{-- Cover Buku --}}
        <div class="ulasan-cover-wrap" style="background: {{ $buku['color'] }}">
            <img src="{{ $buku['cover'] }}" alt="{{ $buku['judul'] }}" class="ulasan-cover-img">
        </div>

        {{-- List Ulasan --}}
        <div class="ulasan-list-wrap">
            @foreach($ulasan as $u)
            <div class="ulasan-card">
                <div class="ulasan-card-header">
                    <img src="{{ $u['avatar'] }}" alt="{{ $u['nama'] }}" class="ulasan-card-avatar">
                    <div>
                        <p class="ulasan-card-nama">{{ $u['nama'] }}</p>
                        <div class="ulasan-card-bintang">
                            @for($i = 0; $i < $u['bintang']; $i++)
                                <span>&#9733;</span>
                            @endfor
                            @for($i = $u['bintang']; $i < 5; $i++)
                                <span class="bintang-kosong">&#9733;</span>
                            @endfor
                        </div>
                    </div>
                </div>
                <p class="ulasan-card-teks">{{ $u['teks'] }}</p>
            </div>
            @endforeach
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/ulasan.js') }}"></script>
@endpush