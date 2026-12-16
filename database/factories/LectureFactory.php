<?php

namespace Database\Factories;

use App\Models\Lecture;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lecture>
 */
class LectureFactory extends Factory
{
    private const NOTES = [
        "Arrêtée à l'épisode 12.",
        'À finir avant la sortie de la suite.',
        'Mon coup de cœur de l’année.',
        'Début lent, ça vaut le coup après.',
        'Reprendre au tome 5.',
    ];

    public function definition(): array
    {
        return [
            'oeuvre_id' => Oeuvre::factory(),
            'user_id' => User::factory(),
            'status' => fake()->randomElement(array_keys(Lecture::STATUTS)),
            // Une fois sur deux, pas de note : la colonne est facultative
            'personal_note' => fake()->optional()->randomElement(self::NOTES),
        ];
    }
}
