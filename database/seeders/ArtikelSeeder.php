<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->oldest('id')->firstOrFail();

        $articles = [
            [
                'judul' => 'Tips Memilih Benih Berkualitas untuk Panen Optimal',
                'slug' => 'tips-memilih-benih-berkualitas-untuk-panen-optimal',
                'kategori' => 'Pertanian',
                'isi' => "Pemilihan benih merupakan langkah awal yang paling menentukan dalam keberhasilan budidaya pertanian. Benih yang sehat, bersertifikat, dan sesuai dengan kondisi tanah setempat akan menghasilkan pertumbuhan tanaman yang seragam serta lebih tahan terhadap serangan hama.\n\nPastikan petani memeriksa daya kecambah benih, tanggal kedaluwarsa kemasan, serta kesesuaian varietas dengan musim tanam yang sedang berjalan. PT Cibedug 3 Sejahtera senantiasa mendampingi mitra tani dalam memilih benih unggul yang teruji kualitasnya.",
                'gambar' => 'images/figma/raw_7.jpeg',
                'status' => 'publish',
            ],
            [
                'judul' => 'Manfaat Website Company Profile bagi Usaha Pertanian',
                'slug' => 'manfaat-website-company-profile-bagi-usaha-pertanian',
                'kategori' => 'Website',
                'isi' => "Transformasi digital kini tidak hanya dibutuhkan oleh perusahaan teknologi, tetapi juga oleh pelaku usaha di sektor agribisnis dan distribusi hasil pertanian. Kehadiran website company profile membantu calon mitra melihat katalog komoditas, standar mutu, serta rekam jejak pengiriman secara transparan.\n\nDengan informasi yang terstruktur dan dapat diperbarui kapan saja melalui dashboard admin, komunikasi bisnis menjadi lebih cepat dan profesional.",
                'gambar' => 'images/figma/content-2.png',
                'status' => 'publish',
            ],
            [
                'judul' => 'Tren Teknologi Informasi untuk Efisiensi Operasional 2026',
                'slug' => 'tren-teknologi-informasi-untuk-efisiensi-operasional-2026',
                'kategori' => 'IT Services',
                'isi' => "Integrasi sistem pencatatan stok, otomasi pelaporan, dan keamanan infrastruktur jaringan menjadi kunci daya saing bisnis di tahun 2026. Perusahaan yang memadukan proses bisnis konvensional dengan aplikasi web modern mampu memangkas kesalahan pencatatan manual dan mempercepat pengambilan keputusan.\n\nTim IT Services PT Cibedug 3 Sejahtera menyediakan layanan konsultasi serta implementasi sistem yang disesuaikan dengan skala operasional perusahaan Anda.",
                'gambar' => 'images/figma/content-3.png',
                'status' => 'publish',
            ],
            [
                'judul' => 'Pupuk Organik untuk Kesuburan Tanah Jangka Panjang',
                'slug' => 'pupuk-organik-untuk-kesuburan-tanah-jangka-panjang',
                'kategori' => 'Pertanian',
                'isi' => "Penggunaan pupuk organik secara seimbang membantu memperbaiki struktur fisik, kimia, dan biologi tanah. Lahan yang dirawat dengan bahan organik memiliki kemampuan menyimpan air lebih baik dan mendukung aktivitas mikroorganisme menguntungkan.\n\nMelalui distribusi pupuk organik berkualitas, kami mendorong praktik pertanian yang produktif sekaligus ramah lingkungan.",
                'gambar' => 'images/figma/raw_9.jpeg',
                'status' => 'publish',
            ],
            [
                'judul' => 'Membangun Website Bisnis yang Cepat dan Responsif',
                'slug' => 'membangun-website-bisnis-yang-cepat-dan-responsif',
                'kategori' => 'Website',
                'isi' => "Sebagian besar pengunjung mengakses website melalui perangkat seluler. Oleh karena itu, desain responsif, struktur navigasi yang jelas, serta waktu muat halaman yang ringan menjadi faktor krusial dalam pengalaman pengguna.\n\nDengan arsitektur Laravel yang rapi dan pengelolaan konten terpusat, website dapat tumbuh seiring berkembangnya kebutuhan bisnis.",
                'gambar' => 'images/figma/raw_2.jpeg',
                'status' => 'publish',
            ],
            [
                'judul' => 'Memilih Sistem Manajemen Gudang yang Tepat untuk Distributor',
                'slug' => 'memilih-sistem-manajemen-gudang-yang-tepat-untuk-distributor',
                'kategori' => 'IT Services',
                'isi' => "Bisnis distribusi membutuhkan visibilitas stok yang akurat agar pengiriman berjalan tepat waktu dan tidak terjadi penumpukan barang. Sistem manajemen gudang yang tepat harus mendukung pencatatan kategori barang, pemantauan transaksi masuk dan keluar, serta fitur ekspor laporan PDF dan Excel.\n\nHal tersebut membantu tim operasional dan manajemen bekerja berdasarkan data yang sinkron.",
                'gambar' => 'images/figma/raw_1.png',
                'status' => 'publish',
            ],
        ];

        foreach ($articles as $article) {
            Artikel::updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, ['user_id' => $admin->id])
            );
        }
    }
}
