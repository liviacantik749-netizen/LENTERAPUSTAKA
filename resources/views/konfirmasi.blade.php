@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/konfirmasi.css') }}">

<div class="konfirmasi-page">

    <a href="javascript:history.back()" class="konfirmasi-back">
        <span>&#8592;</span> Kembali
    </a>

    <div class="konfirmasi-card">

        {{-- Cover Buku --}}
        <div class="konfirmasi-cover-wrap" style="background: {{ $buku['color'] }}">
            <img src="{{ $buku['cover'] }}" alt="{{ $buku['judul'] }}" class="konfirmasi-cover-img">
        </div>

        {{-- Info Konfirmasi --}}
        <div class="konfirmasi-info-box">
            <p class="konfirmasi-info-item">
                <strong>Waktu Peminjaman:</strong> {{ $tglPinjam->translatedFormat('d F Y') }}
            </p>
            <p class="konfirmasi-info-item">
                <strong>Tanggal Pengembalian:</strong> {{ $tglKembali->translatedFormat('d F Y') }}
            </p>

            <p class="konfirmasi-question">Apakah Anda Yakin Untuk Meminjam Buku Ini?</p>

           <div class="konfirmasi-actions">
                <form action="{{ route('buku.selesai', $buku['id']) }}" method="POST" style="display:inline">
                    @csrf
                    <input type="hidden" name="tgl_pinjam" value="{{ $tglPinjam->format('Y-m-d') }}">
                    <input type="hidden" name="tgl_kembali" value="{{ $tglKembali->format('Y-m-d') }}">
                    <button type="submit" class="btn-iya">Iya</button>
                </form>
                <a href="{{ route('buku.pinjam', $buku['id']) }}" class="btn-tidak">Tidak</a>
           </div>
        </div>

    </div>
</div>

@endsection