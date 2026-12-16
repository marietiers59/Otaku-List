<?php

namespace Database\Factories;

use App\Models\Oeuvre;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Studio;

class OeuvreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(3),
            'type' => fake()->randomElement(array_keys(Oeuvre::TYPES)),
            'synopsis' => fake()->paragraph(),
            'annee' => fake()->numberBetween(1980, 2026),
            'status' => fake()->randomElement(array_keys(Oeuvre::STATUTS)),
            'nb_episodes_tomes' => fake()->optional()->numberBetween(1, 200),
            'studio_id' => Studio::inRandomOrder()->value('id'),
            'image' => null,
            'note' => fake()->randomFloat(1, 0, 5),
        ];
    }
}
