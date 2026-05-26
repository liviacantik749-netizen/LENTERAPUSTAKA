@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/akun.css') }}">

<div class="akun-page">

    <div class="akun-container">

        {{-- Header Profil --}}
        <div class="akun-header">
            <div class="akun-avatar">
                {{ strtoupper(substr(session('user_name', 'A'), 0, 1)) }}
            </div>
            <div class="akun-header-info">
                <h2 class="akun-nama">{{ session('user_name', '-') }}</h2>
                <p class="akun-email">{{ session('user_email', '-') }}</p>
            </div>
        </div>

        {{-- Info Akun --}}
        <div class="akun-card">
            <h3 class="akun-card-title">Informasi Akun</h3>
            <table class="akun-table">
                <tr>
                    <td>Nama</td>
                    <td>: {{ session('user_name', '-') }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: {{ session('user_email', '-') }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: {{ session('user_address', '-') }}</td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>: ••••••••</td>
                </tr>
            </table>
            <button class="btn-edit-akun" onclick="bukaEdit()">Edit Profil</button>
        </div>

    </div>
</div>

{{-- Popup Edit Profil --}}
<div id="popupEdit" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
    <div class="popup-edit-box">
        <h3 class="popup-edit-title">Edit Profil</h3>
        @if(session('success'))
            <p class="akun-success">{{ session('success') }}</p>
        @endif
        <form method="POST" action="{{ route('akun.update') }}">
            @csrf
            @method('PUT')
            <div class="akun-form-group">
                <label>Nama</label>
                <input type="text" name="name" class="akun-input" value="{{ session('user_name', '') }}" required>
            </div>
            <div class="akun-form-group">
                <label>Email</label>
                <input type="email" name="email" class="akun-input" value="{{ session('user_email', '') }}" required>
            </div>
            <div class="akun-form-group">
                <label>Password</label>
                <input type="text" name="address" class="akun-input" value="{{ session('user_password', '') }}">
            </div>
            <div class="akun-form-group">
                <label>Alamat</label>
                <input type="text" name="address" class="akun-input" value="{{ session('user_address', '') }}">
            </div>
            <div class="popup-edit-actions">
                <button type="button" onclick="tutupEdit()" class="btn-batal-edit">Batal</button>
                <button type="submit" class="btn-simpan-akun">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaEdit() {
    document.getElementById('popupEdit').style.display = 'flex';
}
function tutupEdit() {
    document.getElementById('popupEdit').style.display = 'none';
}
</script>

@endsection