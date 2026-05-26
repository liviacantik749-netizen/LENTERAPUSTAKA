<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dataBuku()
    {
    return [
        ['id'=>1,  'judul'=>'Cantik Itu Luka',       'penulis'=>'Eka Kurniawan',          'tahun'=>2002, 'genre'=>'romantis, remaja', 'genre_slug'=>'romantis', 'color'=>'#e8b4b8', 'status'=>'Tersedia',
         'cover'=>asset('image/Cantik Itu Luka _ Eka Kurniawan ₊⊹.jpg'),
         'sinopsis'=>'Novel tentang kecantikan, kutukan, dan tragedi keluarga yang berlatar belakang sejarah Indonesia.',
         'ulasan'=>[['nama'=>'reader01','bintang'=>5,'teks'=>'Karya masterpiece Eka Kurniawan. Sangat dalam dan emosional!']]],

        ['id'=>2,  'judul'=>'Eccenteisian',           'penulis'=>'Penulis Lokal',          'tahun'=>2020, 'genre'=>'romantis, remaja', 'genre_slug'=>'romantis', 'color'=>'#3b2314', 'status'=>'Tersedia',
         'cover'=>asset('image/EccedentesiasT.jpg'),
         'sinopsis'=>'Kisah remaja yang penuh warna dan petualangan di kota besar.',
         'ulasan'=>[['nama'=>'booklover','bintang'=>4,'teks'=>'Seru dan mengalir, cocok untuk remaja!']]],

        ['id'=>3,  'judul'=>'Laskar Pelangi',         'penulis'=>'Andrea Hirata',          'tahun'=>2005, 'genre'=>'fiksi',            'genre_slug'=>'fiksi',    'color'=>'#e07040', 'status'=>'Tersedia',
         'cover'=>asset('image/Laskar Pelangi Design_ Andreas Kusumahadi.jpg'),
         'sinopsis'=>'Kisah inspiratif 10 anak Belitung yang berjuang mendapatkan pendidikan di sekolah sederhana.',
         'ulasan'=>[['nama'=>'inspirasi_id','bintang'=>5,'teks'=>'Buku paling inspiratif yang pernah saya baca!']]],

        ['id'=>4,  'judul'=>'Ceros dan Batozar',        'penulis'=>'Chris Van Allsburg',     'tahun'=>2002, 'genre'=>'fantasy',          'genre_slug'=>'fantasy',  'color'=>'#1a3a5c', 'status'=>'Tersedia',
         'cover'=>asset('image/Ceros dan Batozar.jpg'),
         'sinopsis'=>'Petualangan luar angkasa yang penuh kejutan dan misteri.',
         'ulasan'=>[['nama'=>'scifi_fan','bintang'=>4,'teks'=>'Imaginatif dan penuh kejutan di setiap halaman!']]],

        ['id'=>5,  'judul'=>'Bumi Manusia',           'penulis'=>'Pramoedya Ananta Toer',  'tahun'=>1980, 'genre'=>'sejarah',          'genre_slug'=>'sejarah',  'color'=>'#5b7a3a', 'status'=>'Tersedia',
         'cover'=>asset('image/#pram #tetralogi buru #bumi manusia #the earth of mankind #minke #nyai ontosoroh.jpg'),
         'sinopsis'=>'Kisah Minke, pemuda pribumi terpelajar di era kolonial Belanda yang berjuang melawan penindasan.',
         'ulasan'=>[['nama'=>'sejarah_id','bintang'=>5,'teks'=>'Karya agung sastra Indonesia. Wajib dibaca!']]],

        ['id'=>6,  'judul'=>'Panggilku Kartini Saja', 'penulis'=>'Pramoedya Ananta Toer',  'tahun'=>1962, 'genre'=>'sejarah',          'genre_slug'=>'sejarah',  'color'=>'#6b8a4a', 'status'=>'Dipinjam',
         'cover'=>asset('image/Read a book that is by an author from Southeast….jpg'),
         'sinopsis'=>'Kumpulan surat R.A. Kartini yang mengungkap perjuangan emansipasi wanita Indonesia.',
         'ulasan'=>[['nama'=>'feminisme_id','bintang'=>5,'teks'=>'Membuka wawasan tentang perjuangan Kartini!']]],

        ['id'=>7,  'judul'=>'Sejarah Sumatra',        'penulis'=>'William Marsden',        'tahun'=>1783, 'genre'=>'sejarah',          'genre_slug'=>'sejarah',  'color'=>'#c8a020', 'status'=>'Tersedia',
         'cover'=>asset('image/FXbuku_ Sejarah Sumatra.jpg'),
         'sinopsis'=>'Catatan sejarah dan budaya Pulau Sumatra dari perspektif penjelajah Inggris abad ke-18.',
         'ulasan'=>[['nama'=>'history_buff','bintang'=>4,'teks'=>'Referensi penting untuk memahami sejarah Sumatra!']]],

        ['id'=>8,  'judul'=>'Majapahit',              'penulis'=>'Langit Kresna Hariadi',  'tahun'=>2012, 'genre'=>'sejarah',          'genre_slug'=>'sejarah',  'color'=>'#8b6914', 'status'=>'Tersedia',
         'cover'=>asset('image/x.jpg'),
         'sinopsis'=>'Novel sejarah epik tentang kejayaan Kerajaan Majapahit di Nusantara.',
         'ulasan'=>[['nama'=>'nusantara_id','bintang'=>5,'teks'=>'Membangkitkan kebanggaan akan sejarah bangsa!']]],

        ['id'=>9,  'judul'=>'Dilan 1991',             'penulis'=>'Pidi Baiq',              'tahun'=>2015, 'genre'=>'romantis, remaja', 'genre_slug'=>'romantis', 'color'=>'#c84040', 'status'=>'Tersedia',
         'cover'=>asset('image/Gramedia Cirebon - Novel Dilan 2_Dia Adalah Dilanku Tahun 1991.jpg'),
         'sinopsis'=>'Kelanjutan kisah cinta Dilan dan Milea di tahun 1991, penuh romansa dan kenangan manis.',
         'ulasan'=>[['nama'=>'dilanmilea','bintang'=>5,'teks'=>'Lebih sedih dari buku pertama tapi tetap indah!']]],

        ['id'=>10, 'judul'=>'Milea',                  'penulis'=>'Pidi Baiq',              'tahun'=>2016, 'genre'=>'romantis, remaja', 'genre_slug'=>'romantis', 'color'=>'#888888', 'status'=>'Tersedia',
         'cover'=>asset('image/Buku MILEA SUARA DARI DILAN - PIDI BAIQ.jpg'),
         'sinopsis'=>'Novel ini menceritakan kembali kisah cinta antara Dilan dan Milea dari sudut pandang Dilan.',
         'ulasan'=>[['nama'=>'syeila jkt48','bintang'=>5,'teks'=>'Buku ini sangat bagus dan emosional. Sangat recommended!']]],

        ['id'=>11, 'judul'=>'Nebula',                'penulis'=>'Penulis Fantasy',        'tahun'=>2021, 'genre'=>'fantasy',          'genre_slug'=>'fantasy',  'color'=>'#2c2c3a', 'status'=>'Tersedia',
         'cover'=>asset('image/GRAMEDIA MADIUN - NEBULA.jpg'),
         'sinopsis'=>'Dunia fantasy penuh sihir dan petualangan yang akan membawamu ke dimensi lain.',
         'ulasan'=>[['nama'=>'fantasy_reader','bintang'=>4,'teks'=>'World building yang sangat detail dan memukau!']]],

        ['id'=>12, 'judul'=>'Comet',                  'penulis'=>'Tere Liye',              'tahun'=>2018, 'genre'=>'fantasy',          'genre_slug'=>'fantasy',  'color'=>'#c86020', 'status'=>'Dipinjam',
         'cover'=>asset('image/Gramedia Malang - Comet Novels.jpg'),
         'sinopsis'=>'Petualangan seru di dunia paralel yang penuh dengan keajaiban dan misteri komet.',
         'ulasan'=>[['nama'=>'tereliye_fans','bintang'=>5,'teks'=>'Tere Liye selalu berhasil membuat pembaca terpukau!']]],

        ['id'=>13, 'judul'=>'Bumi Manusia', 'penulis'=>'Pramoedya Ananta Toer', 'tahun'=>1980, 'genre'=>'sejarah, fiksi', 'color'=>'#8B4513', 'status'=>'Tersedia',
        'cover'=>'https://via.placeholder.com/220x320/8B4513/fff?text=Bumi+Manusia',
        'sinopsis'=>'Kisah Minke, pemuda pribumi terpelajar di era kolonial Belanda yang jatuh cinta pada Annelies. Novel pertama dari tetralogi Buru karya Pramoedya yang menggugah rasa kemanusiaan dan perlawanan terhadap penindasan.',
        'ulasan'=>[['nama'=>'reader01','bintang'=>5,'teks'=>'Mahakarya sastra Indonesia. Wajib dibaca semua orang!']]],

    ];

    }

    public function index()
    {
        $bestsellers         = array_slice($this->dataBuku(), 0, 5);
        $riwayatList         = session('riwayat_peminjaman', []);
        $ratedIds            = session('rated_ids', []);
        $favoriteIds         = session('favorite_ids', []);
        $riwayatPeminjaman   = count($riwayatList);
        $riwayatPengembalian = count(array_filter($riwayatList, fn($item) =>
            $item['status'] === 'Selesai' || in_array($item['id'], $ratedIds)
        ));
        $koleksiFavorit      = count($favoriteIds);

        return view('homee', compact(
            'bestsellers',
            'riwayatPeminjaman',
            'riwayatPengembalian',
            'koleksiFavorit',
            'favoriteIds'
        ));
    }

    public function detail($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);
        return view('detail', compact('buku'));
    }

    public function ulasan($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);

        $ulasan = [
            ['nama'=>'Kiara Aini Putri', 'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=1',  'teks'=>'Saya suka sekali dengan alur ceritanya. Banyak bagian yang bikin terharu dan senyum-senyum sendiri.'],
            ['nama'=>'Nur Azzahra Dewi', 'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=5',  'teks'=>'Novel ini memberi sudut pandang baru. Bahasa yang digunakan ringan dan mudah dimengerti.'],
            ['nama'=>'Khanza Dwitasari', 'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=9',  'teks'=>'Ceritanya menyentuh hati dan penuh makna. Saya jadi lebih paham karakter utama.'],
            ['nama'=>'Laila Nurulpita',  'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=12', 'teks'=>'Salah satu novel terbaik yang pernah saya baca. Isinya seru dan romantis.'],
        ];

        return view('ulasan', compact('buku', 'ulasan'));
    }

    public function formPinjam($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);
        return view('pinjam', compact('buku'));
    }

    public function submitPinjam(Request $request, $id)
{
    $request->validate([
        'nama'    => 'required|string',
        'email'   => 'required|email',
        'telp'    => 'required|string',
        'alamat'  => 'required|string',
        'tanggal' => 'required|date',
    ]);

    $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);

    session([
        'pinjam_nama'    => $request->nama,
        'pinjam_email'   => $request->email,
        'pinjam_telp'    => $request->telp,
        'pinjam_alamat'  => $request->alamat,
        'pinjam_tanggal' => $request->tanggal,
    ]);

    // Simpan ke database
if (auth()->check()) {
    try {
        \App\Models\Peminjaman::create([
            'user_id'     => auth()->id(),
            'buku_id'     => (int)$id,
            'no_telp'     => $request->telp,
            'alamat'      => $request->alamat,
            'tgl_pinjam'  => $request->tanggal,
            'tgl_kembali' => date('Y-m-d', strtotime($request->tanggal . ' +7 days')),
            'status'      => 'pending',
        ]);
    } catch (\Exception $e) {
        \Log::error('Peminjaman DB error: ' . $e->getMessage());
    }
}

    // Simpan ke session
    $riwayat   = session('riwayat_peminjaman', []);
    $riwayat[] = [
        'id'          => $buku['id'],
        'judul'       => $buku['judul'],
        'penulis'     => $buku['penulis'],
        'cover'       => $buku['cover'],
        'tanggal'     => date('d M Y', strtotime($request->tanggal)),
        'tgl_kembali' => date('d M Y', strtotime($request->tanggal . ' +7 days')),
        'status'      => 'Dipinjam',
    ];

    session(['riwayat_peminjaman' => $riwayat]);
    session()->save();

    return redirect()->route('buku.konfirmasi', $id);
}

    public function konfirmasiPinjam($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);

        $tanggal    = session('pinjam_tanggal', date('Y-m-d'));
        $tglPinjam  = \Carbon\Carbon::parse($tanggal);
        $tglKembali = $tglPinjam->copy()->addDays(7);

        return view('konfirmasi', compact('buku', 'tglPinjam', 'tglKembali'));
    }

    public function selesaiPinjam(Request $request, $id)
{
    $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
    session(['pinjam_tanggal' => $request->tgl_pinjam ?? date('Y-m-d')]);
    return redirect()->route('buku.berhasil', $id);
}

    public function berhasilPinjam($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);
        return view('berhasil', compact('buku'));
    }

    public function buktiPinjam($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);

        $tglPinjam  = \Carbon\Carbon::parse(session('pinjam_tanggal', date('Y-m-d')));
        $tglKembali = $tglPinjam->copy()->addDays(7);

        $peminjam = [
            'nama'   => session('pinjam_nama',   '-'),
            'email'  => session('pinjam_email',  '-'),
            'telp'   => session('pinjam_telp',   '-'),
            'alamat' => session('pinjam_alamat', '-'),
        ];

        return view('bukti', compact('buku', 'tglPinjam', 'tglKembali', 'peminjam'));
    }

    public function favorit()
    {
        $favoriteIds = session('favorite_ids', []);
        $semuaBuku   = $this->dataBuku();

        $favorit = collect($semuaBuku)
            ->filter(fn($buku) => in_array($buku['id'], $favoriteIds))
            ->map(fn($buku) => [
                'id'      => $buku['id'],
                'judul'   => $buku['judul'],
                'penulis' => $buku['penulis'],
                'bintang' => 4,
                'color'   => $buku['color'],
                'cover'   => $buku['cover'],
            ])
            ->values()
            ->toArray();

        return view('favorit', compact('favorit'));
    }

    public function toggleFavorit(Request $request)
    {
        $bookId    = (int) $request->book_id;
        $favorites = session('favorite_ids', []);

        if (in_array($bookId, $favorites)) {
            $favorites = array_values(array_filter($favorites, fn($id) => $id !== $bookId));
            $favorited = false;
        } else {
            $favorites[] = $bookId;
            $favorited   = true;
        }

        session(['favorite_ids' => $favorites]);
        $request->session()->save();

        return response()->json([
            'favorited' => $favorited,
            'total'     => count($favorites)
        ]);
    }

    public function riwayatPinjam()
    {
        $ratedIds = session('rated_ids', []);
        $riwayat  = session('riwayat_peminjaman', []);

        $riwayat = array_map(function($item) use ($ratedIds) {
            if (in_array($item['id'], $ratedIds)) {
                $item['status'] = 'Selesai';
            }
            return $item;
        }, $riwayat);

        return view('riwayat', compact('riwayat'));
    }

    public function berhasilKembali($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);

        $detail = [
            'judul'       => session('kembali_judul',       $buku['judul']),
            'penulis'     => session('kembali_penulis',     $buku['penulis']),
            'cover'       => session('kembali_cover',       $buku['cover']),
            'tgl_pinjam'  => session('kembali_tgl_pinjam',  '-'),
            'tgl_kembali' => session('kembali_tgl_kembali', '-'),
            'denda'       => session('kembali_denda',       'Rp 0'),
        ];

        return view('berhasil_kembali', compact('buku', 'detail'));
    }

    public function simpanKembali(Request $request)
{
    session([
        'kembali_judul'       => $request->judul,
        'kembali_penulis'     => $request->penulis,
        'kembali_cover'       => $request->cover,
        'kembali_tgl_pinjam'  => $request->tgl_pinjam,
        'kembali_tgl_kembali' => $request->tgl_kembali,
        'kembali_denda'       => $request->denda,
    ]);

    $buku = collect($this->dataBuku())->firstWhere('judul', $request->judul);
    $id   = $buku ? $buku['id'] : 1;

    try {
        if (auth()->check()) {
            $peminjaman = \App\Models\Peminjaman::where('user_id', auth()->id())
                ->where('buku_id', $id)
                ->whereIn('status', ['pending', 'dipinjam', 'Dipinjam']) // ✅ cover semua kemungkinan
                ->latest()
                ->first();

            \App\Models\Pengembalian::create([
                'peminjaman_id'    => $peminjaman?->id,
                'user_id'          => auth()->id(),
                'buku_id'          => $id,
                'tgl_pinjam'       => $request->tgl_pinjam,
                'tgl_kembali'      => $request->tgl_kembali,
                'tgl_dikembalikan' => now(),
                'status'           => 'selesai',
                'denda'            => $request->denda ?? 'Rp 0',
            ]);
        }
    } catch (\Exception $e) {
        // Log error tapi tetap lanjut redirect
        \Log::error('Pengembalian error: ' . $e->getMessage());
    }

    // Session riwayat
    $riwayatKembali   = session('riwayat_pengembalian', []);
    $riwayatKembali[] = [
        'id'          => $id,
        'judul'       => $request->judul,
        'penulis'     => $request->penulis,
        'cover'       => $request->cover,
        'tanggal'     => $request->tgl_kembali,
        'tgl_kembali' => $request->tgl_kembali,
        'status'      => 'Selesai',
    ];
    session(['riwayat_pengembalian' => $riwayatKembali]);
    session()->save();

    return response()->json(['id' => $id]); // ✅ Selalu return ini
}

    public function buktiKembali($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);

        $peminjam = [
            'nama'   => session('pinjam_nama',   auth()->user()->name  ?? '-'),
            'email'  => session('pinjam_email',  auth()->user()->email ?? '-'),
            'telp'   => session('pinjam_telp',   '-'),
            'alamat' => session('pinjam_alamat', '-'),
        ];

        $tglPinjam  = \Carbon\Carbon::parse(session('kembali_tgl_pinjam',  date('Y-m-d')));
        $tglKembali = \Carbon\Carbon::parse(session('kembali_tgl_kembali', date('Y-m-d')));
        $denda      = session('kembali_denda', 'Rp 0');

        return view('bukti_kembali', compact('buku', 'peminjam', 'tglPinjam', 'tglKembali', 'denda'));
    }

    public function rating($id)
    {
        $buku = collect($this->dataBuku())->firstWhere('id', (int)$id);
        if (!$buku) abort(404);

        $item = [
            'id'              => $buku['id'],
            'judul'           => $buku['judul'],
            'penulis'         => $buku['penulis'],
            'tanggal_kembali' => now()->format('d M Y'),
            'status'          => 'Selesai',
            'cover'           => $buku['cover'],
        ];

        return view('rating', compact('item'));
    }

    public function simpanRating(Request $request)
{
    // Cari buku di database berdasarkan id
    $buku = \App\Models\Buku::find($request->book_id);

    // Simpan ke database kalau buku ada dan user login
    if (auth()->check() && $buku) {
        \App\Models\Ulasan::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id,
            'rating'  => (int) $request->rating,
            'ulasan'  => $request->ulasan ?? '',
        ]);
    } elseif (auth()->check() && !$buku) {
        // Kalau buku belum ada di database, simpan session aja
        $rated   = session('rated_ids', []);
        $rated[] = (int) $request->book_id;
        session(['rated_ids' => array_unique($rated)]);
        return response()->json(['success' => true]);
    }

    $rated   = session('rated_ids', []);
    $rated[] = (int) $request->book_id;
    session(['rated_ids' => array_unique($rated)]);

    return response()->json(['success' => true]);
}

    public function riwayatKembali()
{
    $riwayat = session('riwayat_pengembalian', []);
    return view('riwayat_kembali', compact('riwayat'));
}
    
}