@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/pinjam.css') }}">

<div class="pinjam-page">

    <a href="{{ route('buku.detail', $buku['id']) }}" class="pinjam-back">
        <span>&#8592;</span> Kembali
    </a>

    <div class="pinjam-wrapper">
        <div class="pinjam-card">
            <h2 class="pinjam-title">Formulir Peminjaman</h2>

            @if(session('success'))
                <div class="pinjam-alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('buku.pinjam.submit', $buku['id']) }}" method="POST">
                @csrf

                <div class="pinjam-field">
                <label>Nama Pengguna</label>
                <div class="pinjam-input-wrap">
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                    <span class="pinjam-icon">&#128100;</span>
                </div>
                @error('nama')<p class="pinjam-error">{{ $message }}</p>@enderror
            </div>

            <div class="pinjam-field">
                <label>Email</label>
                <div class="pinjam-input-wrap">
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    <span class="pinjam-icon">&#9993;</span>
                </div>
                @error('email')<p class="pinjam-error">{{ $message }}</p>@enderror
            </div>

            <div class="pinjam-field">
                <label>No Telp</label>
                <div class="pinjam-input-wrap">
                    <input type="text" name="telp" value="{{ old('telp') }}" required>
                    <span class="pinjam-icon">&#128222;</span>
                </div>
                @error('telp')<p class="pinjam-error">{{ $message }}</p>@enderror
            </div>

            <div class="pinjam-field">
                <label>Alamat</label>
                <div class="pinjam-input-wrap">
                    <input type="text" name="alamat" value="{{ old('alamat') }}" required>
                    <span class="pinjam-icon">&#128205;</span>
                </div>
                @error('alamat')<p class="pinjam-error">{{ $message }}</p>@enderror
            </div>

            <div class="pinjam-field">
                <label>Tanggal peminjaman</label>
                <div class="pinjam-input-wrap">
                    <input type="date" name="tanggal" value="{{ old('tanggal') }}" required>
                    <span class="pinjam-icon">&#128197;</span>
                </div>
                @error('tanggal')<p class="pinjam-error">{{ $message }}</p>@enderror
            </div>
                <div class="pinjam-actions">
                    <button type="submit" class="btn-selesai">SELESAI</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/pinjam.js') }}"></script>
@endpush