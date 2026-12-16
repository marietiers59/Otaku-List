<?php

namespace Database\Seeders;

use App\Models\Episode;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EpisodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Les épisodes de test appartiennent au compte contributeur.
        $contributeur = User::where('role', User::ROLE_CONTRIBUTEUR)->first();

        foreach (Oeuvre::all() as $oeuvre) {
            // Au plus 5 épisodes par œuvre, numérotés 1, 2, 3…
            $nombre = min($oeuvre->nb_episodes_tomes ?? 3, 5);

            for ($numero = 1; $numero <= $nombre; $numero++) {
                Episode::factory()->create([
                    'oeuvre_id' => $oeuvre->id,
                    'episode_number' => $numero,
                    'user_id' => $contributeur?->id,
                ]);
            }
        }
    }
}
