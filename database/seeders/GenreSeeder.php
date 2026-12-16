<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /** Les genres cités dans oeuvres.json : nom => description */
    private const GENRES = [
        'Action' => 'Combats, poursuites et scènes spectaculaires.',
        'Aventure' => 'Un voyage, une quête, des lieux à découvrir.',
        'Comédie' => 'Le but premier est de faire rire.',
        'Drame' => 'Des personnages face à des épreuves difficiles.',
        'Fantasy' => 'Un monde imaginaire où la magie existe.',
        'Dark Fantasy' => 'De la fantasy sombre, violente ou désespérée.',
        'Science-fiction' => 'Sciences et technologies imaginaires, souvent dans le futur.',
        'Espace' => "L'action se déroule dans l'espace.",
        'Mecha' => 'Des robots géants pilotés par des humains.',
        'Surnaturel' => 'Fantômes, démons et pouvoirs inexpliqués.',
        'Horreur' => 'Fait peur et met mal à l’aise.',
        'Gore' => 'Violence très graphique.',
        'Mystère' => 'Une énigme à résoudre.',
        'Thriller' => 'Suspense et tension permanente.',
        'Thriller psychologique' => "Le suspense vient de l'esprit des personnages.",
        'Thriller policier' => 'Enquêtes, crimes et policiers.',
        'Psychologique' => 'Explore les pensées et les émotions des personnages.',
        'Neo-noir' => 'Ambiance sombre héritée des films noirs.',
        'Espionnage' => "Agents secrets et missions d'infiltration.",
        'Historique' => "Inspiré d'une époque réelle du passé.",
        'Steampunk' => 'Machines à vapeur dans un XIXe siècle revisité.',
        'Arts martiaux' => 'Combats à mains nues et techniques ancestrales.',
        'Super-héros' => 'Des personnages dotés de super-pouvoirs.',
        'Scolaire' => "Se déroule au collège, au lycée ou à l'université.",
        'Tranche de vie' => 'Le quotidien de personnages ordinaires.',
        'Sport' => 'Compétitions et dépassement de soi.',
        'Stratégie' => "Plans, ruses et batailles d'intelligence.",
        'Voyage temporel' => 'Des personnages voyagent dans le temps.',
        'Parodie' => "Se moque d'autres œuvres ou d'un genre.",
    ];

    public function run(): void
    {
        foreach (self::GENRES as $nom => $description) {
            Genre::create(['name' => $nom, 'description' => $description]);
        }
    }
}
