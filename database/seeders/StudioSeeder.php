<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Studio;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        Studio::firstOrCreate(
            ['name' => 'Studio Ghibli'],
            ['country' => 'Japon', 'founded_year' => 1985]
        );

        Studio::firstOrCreate(
            ['name' => 'MAPPA'],
            ['country' => 'Japon', 'founded_year' => 2011]
        );

        Studio::firstOrCreate(
            ['name' => 'Madhouse'],
            ['country' => 'Japon', 'founded_year' => 1972]
        );
    }
}
