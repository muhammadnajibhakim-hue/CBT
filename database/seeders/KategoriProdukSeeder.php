<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Pertanian', 'slug' => 'pertanian'],
            ['nama' => 'Teknologi', 'slug' => 'teknologi'],
            ['nama' => 'Sarana Tani', 'slug' => 'sarana-tani'],
        ];

        foreach ($categories as $category) {
            KategoriProduk::updateOrCreate(
                ['slug' => $category['slug']],
                ['nama' => $category['nama']]
            );
        }
    }
}
