<?php

namespace Database\Seeders;

use App\Models\Portofolio;
use Illuminate\Database\Seeder;

class PortofolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            [
                'judul' => 'Website Toko & Katalog Pertanian',
                'slug' => 'website-toko-katalog-pertanian',
                'kategori' => 'Website',
                'deskripsi' => 'Platform penjualan dan katalog hasil tani berbasis web yang memudahkan petani serta pembeli melihat ketersediaan stok, kategori komoditas, dan informasi pengiriman.',
                'gambar' => 'images/figma/content-4.png',
                'link' => 'https://cibedug3sejahtera.co.id/portofolio/toko-pertanian',
                'status' => 'publish',
            ],
            [
                'judul' => 'Rantai Distribusi Beras Lokal Cirebon',
                'slug' => 'rantai-distribusi-beras-lokal-cirebon',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Program kemitraan dan distribusi beras lokal dari gabungan kelompok tani di wilayah Cirebon ke jaringan ritel dan mitra bisnis secara efisien dan terjadwal.',
                'gambar' => 'images/figma/raw_3.jpeg',
                'link' => null,
                'status' => 'publish',
            ],
            [
                'judul' => 'Sistem Manajemen Gudang & Stok',
                'slug' => 'sistem-manajemen-gudang-stok',
                'kategori' => 'IT Services',
                'deskripsi' => 'Sistem internal berbasis web untuk memantau stok gudang komoditas pertanian, pencatatan distribusi harian, serta pelaporan otomatis kepada manajemen.',
                'gambar' => 'images/figma/raw_1.png',
                'link' => null,
                'status' => 'publish',
            ],
            [
                'judul' => 'Website Company Profile Mitra Agribisnis',
                'slug' => 'website-company-profile-mitra-agribisnis',
                'kategori' => 'Website',
                'deskripsi' => 'Pengembangan website profil perusahaan yang menampilkan layanan, katalog produk, rekam jejak proyek, serta formulir konsultasi bisnis yang terintegrasi.',
                'gambar' => 'images/figma/content-2.png',
                'link' => 'https://cibedug3sejahtera.co.id',
                'status' => 'publish',
            ],
            [
                'judul' => 'Pengembangan Lini Pupuk Organik',
                'slug' => 'pengembangan-lini-pupuk-organik',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Inisiatif pendampingan produksi dan distribusi pupuk organik terstandar untuk mendukung pertanian berkelanjutan di tingkat petani mitra.',
                'gambar' => 'images/figma/raw_7.jpeg',
                'link' => null,
                'status' => 'publish',
            ],
            [
                'judul' => 'Digitalisasi Monitoring Panen Petani',
                'slug' => 'digitalisasi-monitoring-panen-petani',
                'kategori' => 'IT Services',
                'deskripsi' => 'Solusi pencatatan data tanam, estimasi panen, dan distribusi hasil tani yang membantu tim lapangan dan mitra menyusun jadwal pasokan secara akurat.',
                'gambar' => 'images/figma/raw_9.jpeg',
                'link' => null,
                'status' => 'publish',
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portofolio::updateOrCreate(
                ['slug' => $portfolio['slug']],
                $portfolio
            );
        }
    }
}
