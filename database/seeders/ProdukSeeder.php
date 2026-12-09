<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $pertanian = KategoriProduk::where('slug', 'pertanian')->firstOrFail();
        $teknologi = KategoriProduk::where('slug', 'teknologi')->firstOrFail();
        $saranaTani = KategoriProduk::where('slug', 'sarana-tani')->firstOrFail();

        $products = [
            [
                'kategori_id' => $pertanian->id,
                'nama' => 'Beras Premium',
                'slug' => 'beras-premium',
                'deskripsi' => 'Beras pilihan dari petani lokal Cibedug dengan kualitas terbaik, pulen, higienis, dan siap memenuhi kebutuhan rumah tangga maupun mitra usaha kuliner dan grosir.',
                'gambar' => 'images/figma/content-1.png',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $saranaTani->id,
                'nama' => 'Pupuk Organik',
                'slug' => 'pupuk-organik',
                'deskripsi' => 'Pupuk organik ramah lingkungan yang diperkaya unsur hara alami untuk menjaga kesuburan tanah serta mendukung produktivitas pertanian berkelanjutan.',
                'gambar' => 'images/figma/raw_2.jpeg',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $pertanian->id,
                'nama' => 'Benih Tanaman Unggul',
                'slug' => 'benih-tanaman-unggul',
                'deskripsi' => 'Benih tanaman pilihan dengan daya tumbuh tinggi dan ketahanan terhadap perubahan cuaca untuk membantu petani mendapatkan hasil panen optimal.',
                'gambar' => 'images/figma/raw_7.jpeg',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $pertanian->id,
                'nama' => 'Jagung Pipilan Kering',
                'slug' => 'jagung-pipilan-kering',
                'deskripsi' => 'Jagung pipilan kering berkualitas standar industri pakan dan pangan dengan kadar air terkontrol dan distribusi tepat waktu.',
                'gambar' => 'images/figma/raw_3.jpeg',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $teknologi->id,
                'nama' => 'Website Company Profile',
                'slug' => 'website-company-profile',
                'deskripsi' => 'Paket pembuatan website profil perusahaan modern, responsif, dan dilengkapi sistem manajemen konten untuk memperkuat kredibilitas bisnis Anda.',
                'gambar' => 'images/figma/content-2.png',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $teknologi->id,
                'nama' => 'Sistem Manajemen Gudang',
                'slug' => 'sistem-manajemen-gudang',
                'deskripsi' => 'Aplikasi web internal untuk mencatat stok komoditas, transaksi masuk-keluar barang, serta laporan operasional secara real-time.',
                'gambar' => 'images/figma/content-3.png',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $teknologi->id,
                'nama' => 'Aplikasi Katalog Digital',
                'slug' => 'aplikasi-katalog-digital',
                'deskripsi' => 'Solusi katalog produk dan pemesanan berbasis web & mobile yang memudahkan pelanggan mengakses informasi ketersediaan produk kapan saja.',
                'gambar' => 'images/figma/raw_9.jpeg',
                'status' => 'aktif',
            ],
        ];

        foreach ($products as $product) {
            Produk::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
