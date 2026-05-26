@extends('layouts.appp')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bukti_kembali.css') }}">

<div class="bktk-page">

    <a href="javascript:history.back()" class="bktk-back">
        <span>&#8592;</span> Kembali
    </a>

    <div class="bktk-wrapper">
        <div class="bktk-card" id="buktiKembaliCard">

            {{-- Header --}}
            <div class="bktk-header">
                <div class="bktk-logo-icon">
                    <svg width="56" height="56" viewBox="0 0 56 56" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="28" cy="28" r="28" fill="#c8972a" opacity="0.15"/>
                        <text x="28" y="36" text-anchor="middle" font-size="26">📖</text>
                        @for($i = 0; $i < 8; $i++)
                        <line x1="28" y1="4" x2="28" y2="10"
                            stroke="#c8972a" stroke-width="2" stroke-linecap="round"
                            transform="rotate({{ $i * 45 }} 28 28)"/>
                        @endfor
                    </svg>
                </div>
                <h2 class="bktk-nama-lib">LENTERAPUSTAKA</h2>
                <h3 class="bktk-judul-doc">Bukti Pengembalian Buku</h3>
            </div>

            {{-- Tanggal --}}
            <div class="bktk-tanggal">
                <p>Tanggal peminjaman &nbsp;: {{ $tglPinjam->translatedFormat('d F Y') }}</p>
                <p>Tanggal pengembalian : {{ $tglKembali->translatedFormat('d F Y') }}</p>
            </div>

            {{-- Data Peminjam --}}
            <div class="bktk-section-title">Data Peminjam</div>
            <div class="bktk-section-body">
                <table class="bktk-table">
                    <tr><td>Nama Pengguna</td><td>: {{ $peminjam['nama'] }}</td></tr>
                    <tr><td>Email</td><td>: {{ $peminjam['email'] }}</td></tr>
                    <tr><td>No Telp</td><td>: {{ $peminjam['telp'] }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $peminjam['alamat'] }}</td></tr>
                </table>
            </div>

            {{-- Data Buku --}}
            <div class="bktk-section-title">Data Buku</div>
            <div class="bktk-section-body">
                <table class="bktk-table">
                    <tr><td>Judul Buku</td><td>: {{ $buku['judul'] }}</td></tr>
                    <tr><td>Penulis</td><td>: {{ $buku['penulis'] }}</td></tr>
                    <tr><td>Kategori</td><td>: {{ ucfirst($buku['genre_slug']) }}</td></tr>
                    <tr><td>Jumlah Buku</td><td>: 1 Buku</td></tr>
                </table>
            </div>

            {{-- Status --}}
            <div class="bktk-section-title">Di Pinjam</div>
            <div class="bktk-section-body">
                <table class="bktk-table">
                    <tr><td>Status</td><td>: Sudah Dikembalikan</td></tr>
                    <tr><td>Keterlambatan</td><td>: 0 Hari</td></tr>
                    <tr><td>Denda</td><td>: {{ $denda }}</td></tr>
                </table>
            </div>

            {{-- Download --}}
            <div class="bktk-footer">
                <button class="btn-download-kembali" onclick="downloadPDF()">
                    &#8659; Download PDF
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    const element = document.getElementById('buktiKembaliCard');
    const btn = document.querySelector('.btn-download-kembali');
    btn.textContent = 'Mengunduh...';
    btn.disabled = true;

    const opt = {
        margin:      0.5,
        filename:    'bukti-pengembalian-{{ $buku['judul'] }}.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF:       { unit: 'in', format: 'a5', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(() => {
        btn.textContent = '↓ Download PDF';
        btn.disabled = false;
    });
}
</script>
@endpush