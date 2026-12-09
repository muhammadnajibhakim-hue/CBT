<?php

namespace Database\Factories;

use App\Models\KategoriProduk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<KategoriProduk>
 */
class KategoriProdukFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->unique()->words(2, true);

        return [
            'nama' => Str::title($nama),
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(100, 999),
            'jumlah_produk' => 0,
        ];
    }
}
