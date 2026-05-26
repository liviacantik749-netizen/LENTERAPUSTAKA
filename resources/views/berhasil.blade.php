@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/berhasil.css') }}">

<div class="berhasil-page">

    <a href="{{ route('homee') }}" class="berhasil-back">
        <span>&#8592;</span> Kembali
    </a>

    {{-- Card Buku --}}
    <div class="berhasil-card" style="border-color: {{ $buku['color'] }}">
        <div class="berhasil-cover-wrap" style="background: {{ $buku['color'] }}">
            <img src="{{ $buku['cover'] }}" alt="{{ $buku['judul'] }}" class="berhasil-cover-img">
        </div>
        <a href="{{ route('buku.bukti', $buku['id']) }}" class="btn-bukti">Bukti Peminjaman</a>
    </div>

</div>

{{-- POPUP --}}
<div class="popup-overlay" id="popupBerhasil" style="display:flex;">
    <div class="popup-box">
        <p class="popup-msg">Peminjaman Berhasil!!!</p>
        <button class="btn-popup-ya" id="btnYa">Ya</button>
    </div>
</div>

<script>
    document.getElementById('btnYa').addEventListener('click', function() {
        document.getElementById('popupBerhasil').style.display = 'none';
    });
</script>

@endsection