<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Genre>
 */
class GenreFactory extends Factory
{
    public function definition(): array
    {
        return [
            // unique() : deux genres d'un même test n'ont jamais le même nom
            'name' => ucfirst(fake()->unique()->word()),
            'description' => fake()->sentence(),
        ];
    }
}
