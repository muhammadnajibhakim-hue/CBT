<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'judul' => 'Panen & Sortir Hasil Pertanian Lokal',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Dokumentasi kegiatan sortir hasil panen petani mitra sebelum proses pengemasan dan distribusi.',
                'gambar' => 'images/figma/raw_4.png',
                'status' => 'aktif',
            ],
            [
                'judul' => 'Pengembangan Aplikasi Web Perusahaan',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Sesi perancangan dan pengembangan website company profile serta sistem informasi klien.',
                'gambar' => 'images/figma/content-2.png',
                'status' => 'aktif',
            ],
            [
                'judul' => 'Monitoring Infrastruktur & IT Services',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Pemeliharaan sistem, server, dan dukungan teknis operasional harian tim IT.',
                'gambar' => 'images/figma/content-3.png',
                'status' => 'aktif',
            ],
            [
                'judul' => 'Kualitas Gabah & Beras Pilihan',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Pemeriksaan mutu gabah dan beras premium di gudang penyimpanan perusahaan.',
                'gambar' => 'images/figma/content-1.png',
                'status' => 'aktif',
            ],
            [
                'judul' => 'Edukasi Pupuk Organik & Lahan Tani',
                'kategori' => 'Kegiatan',
                'deskripsi' => 'Kegiatan pendampingan penggunaan pupuk organik dan benih unggul bersama mitra tani.',
                'gambar' => 'images/figma/raw_7.jpeg',
                'status' => 'aktif',
            ],
            [
                'judul' => 'Rapat Koordinasi Tim Agribisnis & IT',
                'kategori' => 'Kegiatan',
                'deskripsi' => 'Kolaborasi lintas divisi pertanian dan teknologi informasi dalam merancang solusi terpadu.',
                'gambar' => 'images/figma/raw_8.jpeg',
                'status' => 'aktif',
            ],
        ];

        foreach ($galleries as $gallery) {
            Galeri::updateOrCreate(
                ['judul' => $gallery['judul']],
                $gallery
            );
        }
    }
}
