<?php

namespace Database\Factories;

use App\Models\Galeri;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Galeri>
 */
class GaleriFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'kategori' => fake()->randomElement(['Pertanian', 'Teknologi', 'Kegiatan']),
            'deskripsi' => fake()->sentence(10),
            'gambar' => 'images/figma/raw_4.png',
            'status' => 'aktif',
        ];
    }
}
