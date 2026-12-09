<?php

namespace Database\Factories;

use App\Models\Layanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Layanan>
 */
class LayananFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->sentence(3),
            'kategori' => fake()->randomElement(['Pertanian', 'Web Development', 'IT Services']),
            'deskripsi' => fake()->paragraph(2),
            'icon' => 'wheat.svg',
            'gambar' => 'images/figma/content-2.png',
            'status' => 'aktif',
        ];
    }
}
