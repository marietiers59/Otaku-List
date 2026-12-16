<?php

namespace Database\Seeders;

use App\Models\Episode;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Données de la démo en ligne : celles du projet, avec deux adaptations.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        // Titres lisibles à la place du faux latin de Faker.
        foreach (Episode::all() as $episode) {
            $episode->forceFill(['title' => "Épisode {$episode->episode_number}"])->save();
        }

        // Le mot de passe du README est public : celui de l'administrateur devient aléatoire en ligne.
        User::where('email', 'admin@example.com')->firstOrFail()
            ->forceFill(['password' => Hash::make(Str::random(40))])->save();
    }
}
