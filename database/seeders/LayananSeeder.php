<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nama' => 'Distributor Hasil Pertanian',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Penyediaan beras, pupuk organik, benih tanaman unggul, dan komoditas hasil pertanian berkualitas langsung dari jaringan petani lokal dengan standar sortir ketat.',
                'icon' => 'wheat.svg',
                'gambar' => 'images/figma/content-1.png',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Web Development',
                'kategori' => 'Web Development',
                'deskripsi' => 'Pengembangan website company profile, katalog produk, dan aplikasi web custom yang cepat, aman, responsif, dan mudah dikelola menggunakan Laravel.',
                'icon' => 'code.svg',
                'gambar' => 'images/figma/content-2.png',
                'status' => 'aktif',
            ],
            [
                'nama' => 'IT Services',
                'kategori' => 'IT Services',
                'deskripsi' => 'Layanan konsultasi teknologi informasi, integrasi sistem operasional, pemeliharaan infrastruktur jaringan, serta dukungan teknis berkelanjutan untuk perusahaan.',
                'icon' => 'server-cog.svg',
                'gambar' => 'images/figma/content-3.png',
                'status' => 'aktif',
            ],
        ];

        foreach ($services as $service) {
            Layanan::updateOrCreate(
                ['nama' => $service['nama']],
                $service
            );
        }
    }
}
