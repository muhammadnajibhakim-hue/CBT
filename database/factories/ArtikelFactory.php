<?php

namespace Database\Factories;

use App\Models\Artikel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Artikel>
 */
class ArtikelFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->unique()->sentence(5);

        return [
            'user_id' => User::factory(),
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numberBetween(100, 999),
            'kategori' => fake()->randomElement(['Pertanian', 'Website', 'IT Services']),
            'isi' => fake()->paragraphs(4, true),
            'gambar' => 'images/figma/raw_7.jpeg',
            'status' => 'publish',
        ];
    }
}
