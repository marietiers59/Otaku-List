<?php

namespace Database\Factories;

use App\Models\Episode;
use App\Models\Oeuvre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Episode>
 */
class EpisodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'episode_number' => 1,
            'release_date' => fake()->dateTimeBetween('-10 years', 'now'),
            'oeuvre_id' => Oeuvre::factory(),
            'user_id' => null,
        ];
    }
}
