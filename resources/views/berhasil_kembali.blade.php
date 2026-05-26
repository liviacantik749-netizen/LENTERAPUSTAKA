@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/berhasil_kembali.css') }}">

<div class="bk-page">

    <a href="{{ route('riwayat.pinjam') }}" class="bk-back">
        <span>&#8592;</span> Kembali
    </a>

    {{-- Icon centang --}}
    <div class="bk-icon-wrap">
        <svg width="80" height="80" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
            <path d="M40 4
                L47 14 L59 10 L58 23 L70 27 L63 38
                L70 49 L58 53 L59 66 L47 62 L40 72
                L33 62 L21 66 L22 53 L10 49 L17 38
                L10 27 L22 23 L21 10 L33 14 Z"
                fill="none" stroke="#3a7a3a" stroke-width="3"/>
            <polyline points="26,40 36,52 56,30"
                stroke="#3a7a3a" stroke-width="4"
                stroke-linecap="round" stroke-linejoin="round"
                fill="none"/>
        </svg>
    </div>

    <h2 class="bk-title">Buku Ini Berhasil Di Kembalikan</h2>
    <p class="bk-subtitle">Terimakasih Telah Mengembalikan Buku Ini</p>

    <a href="{{ route('buku.bukti.kembali', $buku['id']) }}" class="btn-lihat-bukti">
    Lihat Bukti Pengembalian Buku
    </a>

    {{-- Card buku --}}
    <div class="bk-card">
        <div class="bk-cover">
            <img src="{{ $detail['cover'] }}" alt="{{ $detail['judul'] }}">
        </div>
        <div class="bk-info">
            <p class="bk-judul">{{ $detail['judul'] }}</p>
            <p class="bk-penulis">{{ $detail['penulis'] }}</p>
            <table class="bk-table">
                <tr><td>Tanggal Peminjaman</td><td>: {{ $detail['tgl_pinjam'] }}</td></tr>
                <tr><td>Batas Pengembalian</td><td>: {{ $detail['tgl_kembali'] }}</td></tr>
                <tr><td>Denda</td><td>: {{ $detail['denda'] }}</td></tr>
            </table>
        </div>
        <a href="{{ route('rating', $buku['id']) }}" class="btn-rating">Beri Rating</a>
    </div>

</div>

@endsection