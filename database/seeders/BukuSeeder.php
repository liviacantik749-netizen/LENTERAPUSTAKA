<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            ['id'=>1,  'judul'=>'Cantik Itu Luka',       'penulis'=>'Eka Kurniawan',          'tahun'=>2002, 'genre'=>'romantis', 'genre_slug'=>'romantis', 'color'=>'#e8b4b8', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Novel tentang kecantikan, kutukan, dan tragedi keluarga.', 'cover'=>'Cantik Itu Luka _ Eka Kurniawan ₊⊹.jpg'],
            ['id'=>2,  'judul'=>'Eccenteisian',           'penulis'=>'Penulis Lokal',          'tahun'=>2020, 'genre'=>'romantis', 'genre_slug'=>'romantis', 'color'=>'#3b2314', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Kisah remaja yang penuh warna.', 'cover'=>'https://via.placeholder.com/220x320/3b2314/fff?text=Ecc'],
            ['id'=>3,  'judul'=>'Laskar Pelangi',         'penulis'=>'Andrea Hirata',          'tahun'=>2005, 'genre'=>'fiksi',    'genre_slug'=>'fiksi',    'color'=>'#e07040', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Kisah inspiratif 10 anak Belitung.', 'cover'=>'https://via.placeholder.com/220x320/e07040/fff?text=Laskar'],
            ['id'=>4,  'judul'=>'Code of Zathura',        'penulis'=>'Chris Van Allsburg',     'tahun'=>2002, 'genre'=>'fantasy',  'genre_slug'=>'fantasy',  'color'=>'#1a3a5c', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Petualangan luar angkasa.', 'cover'=>'https://via.placeholder.com/220x320/1a3a5c/fff?text=Code'],
            ['id'=>5,  'judul'=>'Bumi Manusia',           'penulis'=>'Pramoedya Ananta Toer',  'tahun'=>1980, 'genre'=>'sejarah',  'genre_slug'=>'sejarah',  'color'=>'#5b7a3a', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Kisah Minke di era kolonial Belanda.', 'cover'=>'https://via.placeholder.com/220x320/5b7a3a/fff?text=Bumi'],
            ['id'=>6,  'judul'=>'Panggilku Kartini Saja', 'penulis'=>'Pramoedya Ananta Toer',  'tahun'=>1962, 'genre'=>'sejarah',  'genre_slug'=>'sejarah',  'color'=>'#6b8a4a', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Kumpulan surat R.A. Kartini.', 'cover'=>'https://via.placeholder.com/220x320/6b8a4a/fff?text=Kartini'],
            ['id'=>7,  'judul'=>'Sejarah Sumatra',        'penulis'=>'William Marsden',        'tahun'=>1783, 'genre'=>'sejarah',  'genre_slug'=>'sejarah',  'color'=>'#c8a020', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Catatan sejarah Pulau Sumatra.', 'cover'=>'https://via.placeholder.com/220x320/c8a020/fff?text=Sumatra'],
            ['id'=>8,  'judul'=>'Majapahit',              'penulis'=>'Langit Kresna Hariadi',  'tahun'=>2012, 'genre'=>'sejarah',  'genre_slug'=>'sejarah',  'color'=>'#8b6914', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Novel sejarah epik Kerajaan Majapahit.', 'cover'=>'https://via.placeholder.com/220x320/8b6914/fff?text=Majapahit'],
            ['id'=>9,  'judul'=>'Dilan 1991',             'penulis'=>'Pidi Baiq',              'tahun'=>2015, 'genre'=>'romantis', 'genre_slug'=>'romantis', 'color'=>'#c84040', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Kelanjutan kisah cinta Dilan dan Milea.', 'cover'=>'https://via.placeholder.com/220x320/c84040/fff?text=Dilan'],
            ['id'=>10, 'judul'=>'Milea',                  'penulis'=>'Pidi Baiq',              'tahun'=>2016, 'genre'=>'romantis', 'genre_slug'=>'romantis', 'color'=>'#888888', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Kisah cinta dari sudut pandang Dilan.', 'cover'=>'https://via.placeholder.com/220x320/888888/fff?text=Milea'],
            ['id'=>11, 'judul'=>'Meravel',                'penulis'=>'Penulis Fantasy',        'tahun'=>2021, 'genre'=>'fantasy',  'genre_slug'=>'fantasy',  'color'=>'#2c2c3a', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Dunia fantasy penuh sihir.', 'cover'=>'https://via.placeholder.com/220x320/2c2c3a/fff?text=Meravel'],
            ['id'=>12, 'judul'=>'Komet',                  'penulis'=>'Tere Liye',              'tahun'=>2018, 'genre'=>'fantasy',  'genre_slug'=>'fantasy',  'color'=>'#c86020', 'stok'=>10, 'status'=>'Tersedia', 'sinopsis'=>'Petualangan di dunia paralel.', 'cover'=>'https://via.placeholder.com/220x320/c86020/fff?text=Komet'],
        ];

        foreach ($buku as $b) {
            Buku::insertOrIgnore($b);
        }
    }
}