<?php

namespace Database\Factories;

use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Portofolio>
 */
class PortofolioFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->unique()->sentence(3);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numberBetween(100, 999),
            'kategori' => fake()->randomElement(['Website', 'Pertanian', 'IT Services']),
            'deskripsi' => fake()->paragraphs(2, true),
            'gambar' => 'images/figma/content-4.png',
            'link' => fake()->url(),
            'status' => 'publish',
        ];
    }
}
