<?php

namespace Database\Factories;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->unique()->words(3, true);

        return [
            'kategori_id' => KategoriProduk::factory(),
            'nama' => Str::title($nama),
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(100, 999),
            'deskripsi' => fake()->paragraphs(2, true),
            'gambar' => 'images/figma/content-1.png',
            'status' => 'aktif',
        ];
    }
}
