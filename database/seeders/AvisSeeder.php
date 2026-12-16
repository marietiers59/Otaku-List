<?php

namespace Database\Seeders;

use App\Models\Avis;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Seeder;

class AvisSeeder extends Seeder
{
    public function run(): void
    {
        $oeuvres = Oeuvre::pluck('id');

        foreach (User::all() as $user) {
            // 6 œuvres différentes : la clé (oeuvre_id, user_id) interdit les doublons
            foreach ($oeuvres->random(min(6, $oeuvres->count())) as $oeuvreId) {
                Avis::factory()->create([
                    'oeuvre_id' => $oeuvreId,
                    'user_id' => $user->id,
                    'created_at' => fake()->dateTimeBetween('-6 months'),
                ]);
            }
        }
    }
}
