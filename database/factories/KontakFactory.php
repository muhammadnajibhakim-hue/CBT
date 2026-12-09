<?php

namespace Database\Factories;

use App\Models\Kontak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kontak>
 */
class KontakFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->safeEmail(),
            'no_hp' => '0812'.fake()->numerify('########'),
            'subjek' => fake()->sentence(4),
            'pesan' => fake()->paragraph(),
            'status' => 'baru',
        ];
    }
}
