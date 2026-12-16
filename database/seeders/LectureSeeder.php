<?php

namespace Database\Seeders;

use App\Models\Lecture;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Seeder;

class LectureSeeder extends Seeder
{
    public function run(): void
    {
        $oeuvres = Oeuvre::pluck('id');

        foreach (User::all() as $user) {
            foreach ($oeuvres->random(min(5, $oeuvres->count())) as $oeuvreId) {
                Lecture::factory()->create(['oeuvre_id' => $oeuvreId, 'user_id' => $user->id]);
            }
        }
    }
}
