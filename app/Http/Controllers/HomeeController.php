<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeeController extends Controller
{
    public function index()
    {
       $bestsellers = [
            ['id' => 1, 'judul' => 'Dilan 1990',        'cover' => asset('image/Dilan1990 (Dilan1).jpg'),   'genre' => 'Romantis',    'color' => '#1a3a6a', 'color1' => '#1a3a6a', 'color2' => '#0d2248', 'label' => 'Dilan 1990',        'sub' => ''],
            ['id' => 2, 'judul' => 'Laut Bercerita',     'cover' => asset('image/Laut Bercerita _ Leila S_ Chudori ₊⊹.jpg'),        'genre' => 'Fiksi',       'color' => '#1a5c8a', 'color1' => '#1a5c8a', 'color2' => '#0d3a5c', 'label' => 'Laut Bercerita',     'sub' => ''],
            ['id' => 3, 'judul' => '3726 MDPL',          'cover' => asset('image/Novel 3726 MDPL - Nurwina Sari.jpg'),        'genre' => 'Petualangan', 'color' => '#2a6a4a', 'color1' => '#2a6a4a', 'color2' => '#1a5038', 'label' => '3726 MDPL',          'sub' => ''],
            ['id' => 4, 'judul' => 'Bandung After Rain', 'cover' => asset('image/Gramedia Bogor - Novel Bandung After Rain.jpg'), 'genre' => 'Romantis',    'color' => '#4a6a9a', 'color1' => '#4a6a9a', 'color2' => '#2a4a7a', 'label' => 'Bandung After Rain', 'sub' => ''],
            ['id' => 5, 'judul' => 'Berandal Bandung',   'cover' => asset('image/Gramedia Makassar - Berandal Bandung.jpg'),    'genre' => 'Drama',       'color' => '#8a4a70', 'color1' => '#8a4a70', 'color2' => '#6a2a50', 'label' => 'Berandal Bandung',   'sub' => ''],
        ];
        return view('homee', [
            'bestsellers'        => $bestsellers,
            'riwayatPeminjaman'  => 4,
            'riwayatPengembalian'=> 3,
            'koleksiFavorit'     => 6,
        ]);
    }

    public function detail($id)
    {
        $semuaBuku = [
            ['id'=>1,  'judul'=>'Cantik Itu Luka',      'penulis'=>'Eka Kurniawan',   'tahun'=>2002, 'genre'=>'romantis, remaja', 'color'=>'#e8b4b8', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/e8b4b8/fff?text=Cantik',
            'sinopsis'=>'Novel tentang kecantikan, kutukan, dan tragedi keluarga yang berlatar belakang sejarah Indonesia.',
            'ulasan'=>[['nama'=>'reader01','bintang'=>5,'teks'=>'Karya masterpiece Eka Kurniawan. Sangat dalam dan emosional!']]],

            ['id'=>2,  'judul'=>'Eccenteisian',          'penulis'=>'Penulis Lokal',   'tahun'=>2020, 'genre'=>'romantis, remaja', 'color'=>'#3b2314', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/3b2314/fff?text=Ecc',
            'sinopsis'=>'Kisah remaja yang penuh warna dan petualangan di kota besar.',
            'ulasan'=>[['nama'=>'booklover','bintang'=>4,'teks'=>'Seru dan mengalir, cocok untuk remaja!']]],

            ['id'=>3,  'judul'=>'Laskar Pelangi',        'penulis'=>'Andrea Hirata',   'tahun'=>2005, 'genre'=>'fiksi',            'color'=>'#e07040', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/e07040/fff?text=Laskar',
            'sinopsis'=>'Kisah inspiratif 10 anak Belitung yang berjuang mendapatkan pendidikan di sekolah sederhana.',
            'ulasan'=>[['nama'=>'inspirasi_id','bintang'=>5,'teks'=>'Buku paling inspiratif yang pernah saya baca!']]],

            ['id'=>4,  'judul'=>'Code of Zathura',       'penulis'=>'Chris Van Allsburg','tahun'=>2002,'genre'=>'fantasy',         'color'=>'#1a3a5c', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/1a3a5c/fff?text=Code',
            'sinopsis'=>'Petualangan luar angkasa yang penuh kejutan dan misteri.',
            'ulasan'=>[['nama'=>'scifi_fan','bintang'=>4,'teks'=>'Imaginatif dan penuh kejutan di setiap halaman!']]],

            ['id'=>9, 'judul'=>'Dilan 1990', 'penulis'=>'Pidi Baiq', 'tahun'=>2014, 'genre'=>'romantis', 'color'=>'#8b5a2b', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/8b5a2b/fff?text=Dilan+1990',
            'sinopsis'=>'Kisah cinta remaja antara Dilan dan Milea yang penuh momen manis, lucu, dan berkesan di masa SMA.',
            'ulasan'=>[['nama'=>'pecintanovel','bintang'=>5,'teks'=>'Romantis, lucu, dan membuat pembaca terbawa suasana.']]],

            ['id'=>6,  'judul'=>'Panggilku Kartini Saja','penulis'=>'Pramoedya Ananta Toer','tahun'=>1962,'genre'=>'sejarah',      'color'=>'#6b8a4a', 'status'=>'Dipinjam',
            'cover'=>'https://via.placeholder.com/220x320/6b8a4a/fff?text=Kartini',
            'sinopsis'=>'Kumpulan surat R.A. Kartini yang mengungkap perjuangan emansipasi wanita Indonesia.',
            'ulasan'=>[['nama'=>'feminisme_id','bintang'=>5,'teks'=>'Membuka wawasan tentang perjuangan Kartini!']]],

            ['id'=>7,  'judul'=>'Sejarah Sumatra',       'penulis'=>'William Marsden',  'tahun'=>1783,'genre'=>'sejarah',          'color'=>'#c8a020', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/c8a020/fff?text=Sumatra',
            'sinopsis'=>'Catatan sejarah dan budaya Pulau Sumatra dari perspektif penjelajah Inggris abad ke-18.',
            'ulasan'=>[['nama'=>'history_buff','bintang'=>4,'teks'=>'Referensi penting untuk memahami sejarah Sumatra!']]],

            ['id'=>8,  'judul'=>'Majapahit',             'penulis'=>'Langit Kresna Hariadi','tahun'=>2012,'genre'=>'sejarah',      'color'=>'#8b6914', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/8b6914/fff?text=Majapahit',
            'sinopsis'=>'Novel sejarah epik tentang kejayaan Kerajaan Majapahit di Nusantara.',
            'ulasan'=>[['nama'=>'nusantara_id','bintang'=>5,'teks'=>'Membangkitkan kebanggaan akan sejarah bangsa!']]],

            ['id'=>9,  'judul'=>'Dilan 1991',            'penulis'=>'Pidi Baiq',        'tahun'=>2015,'genre'=>'romantis, remaja', 'color'=>'#c84040', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/c84040/fff?text=Dilan',
            'sinopsis'=>'Kelanjutan kisah cinta Dilan dan Milea di tahun 1991, penuh romansa dan kenangan manis.',
            'ulasan'=>[['nama'=>'dilanmilea','bintang'=>5,'teks'=>'Lebih sedih dari buku pertama tapi tetap indah!']]],

            ['id'=>10, 'judul'=>'Milea',                 'penulis'=>'Pidi Baiq',        'tahun'=>2016,'genre'=>'romantis, remaja', 'color'=>'#888888', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/888888/fff?text=Milea',
            'sinopsis'=>'Novel ini menceritakan kembali kisah cinta antara Dilan dan Milea dari sudut pandang Dilan.',
            'ulasan'=>[['nama'=>'syeila jkt48','bintang'=>5,'teks'=>'Buku ini sangat bagus dan emosional. Ceritanya dari sudut pandang Milea membuat pembaca lebih memahami perasaan Milea. Sangat recommended!']]],

            ['id'=>11, 'judul'=>'Meravel',               'penulis'=>'Penulis Fantasy',  'tahun'=>2021,'genre'=>'fantasy',          'color'=>'#2c2c3a', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/2c2c3a/fff?text=Meravel',
            'sinopsis'=>'Dunia fantasy penuh sihir dan petualangan yang akan membawamu ke dimensi lain.',
            'ulasan'=>[['nama'=>'fantasy_reader','bintang'=>4,'teks'=>'World building yang sangat detail dan memukau!']]],

            ['id'=>12, 'judul'=>'Komet',                 'penulis'=>'Tere Liye',        'tahun'=>2018,'genre'=>'fantasy',          'color'=>'#c86020', 'status'=>'Dipinjam',
            'cover'=>'https://via.placeholder.com/220x320/c86020/fff?text=Komet',
            'sinopsis'=>'Petualangan seru di dunia paralel yang penuh dengan keajaiban dan misteri komet.',
            'ulasan'=>[['nama'=>'tereliye_fans','bintang'=>5,'teks'=>'Tere Liye selalu berhasil membuat pembaca terpukau!']]],

            ['id'=>13, 'judul'=>'Bumi Manusia', 'penulis'=>'Pramoedya Ananta Toer', 'tahun'=>1980, 'genre'=>'sejarah, fiksi', 'color'=>'#8B4513', 'status'=>'Tersedia',
            'cover'=>'https://via.placeholder.com/220x320/8B4513/fff?text=Bumi+Manusia',
            'sinopsis'=>'Kisah Minke, pemuda pribumi terpelajar di era kolonial Belanda yang jatuh cinta pada Annelies. Novel pertama dari tetralogi Buru karya Pramoedya yang menggugah rasa kemanusiaan dan perlawanan terhadap penindasan.',
            'ulasan'=>[['nama'=>'reader01','bintang'=>5,'teks'=>'Mahakarya sastra Indonesia. Wajib dibaca semua orang!']]],
        ];

        $buku = collect($semuaBuku)->firstWhere('id', (int)$id);

        if (!$buku) abort(404);

        return view('detail', compact('buku'));

        $ulasan = [
                ['nama'=>'Kiara Aini Putri',  'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=1',  'teks'=>'Saya suka sekali dengan alur ceritanya. Banyak bagian yang bikin terharu dan senyum-senyum sendiri. Milea: Suara dari Dilan benar-benar menarik dibaca.'],
                ['nama'=>'Nur Azzahra Dewi',  'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=5',  'teks'=>'Novel ini memberi sudut pandang baru dari kisah Dilan dan Milea. Bahasa yang digunakan ringan dan mudah dimengerti. Cocok untuk remaja.'],
                ['nama'=>'Khanza Dwitasari',  'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=9',  'teks'=>'Ceritanya menyentuh hati dan penuh makna. Saya jadi lebih paham karakter Milea setelah membaca Milea: Suara dari Dilan.'],
                ['nama'=>'Laila Nurulpita',   'bintang'=>5, 'avatar'=>'https://i.pravatar.cc/40?img=12', 'teks'=>'Salah satu novel terbaik yang pernah saya baca. Isinya seru, romantis, dan ada pesan kehidupan juga. Tidak membosankan sama sekali.'],
            ];

            return view('ulasan', compact('buku', 'ulasan'));

         }

    public function favorit() { return view('pages.favorit'); }
    public function toggleFavorit(Request $request)
    {
        $request->validate(['book_id'=>'required|integer','status'=>'required|boolean']);
        return response()->json(['success' => true]);
    }
}