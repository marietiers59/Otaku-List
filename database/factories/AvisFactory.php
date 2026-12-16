<?php

namespace Database\Factories;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Avis>
 */
class AvisFactory extends Factory
{
    /** Avis réalistes : [titre, contenu, note] */
    private const AVIS = [
        ['Un chef-d’œuvre', 'Histoire prenante du début à la fin, personnages attachants. À lire absolument.', 5],
        ['Très bonne surprise', "Je ne m'attendais à rien et j'ai tout dévoré en une semaine.", 4.5],
        ['Solide', 'Bonne histoire, quelques longueurs au milieu mais la fin rattrape tout.', 4],
        ['Visuellement superbe', "Le dessin et l'animation sont magnifiques, le scénario un peu moins.", 3.5],
        ['Sympa sans plus', 'Agréable à suivre, mais vite oublié.', 3],
        ['Déçu', 'Le début promettait beaucoup, la suite tourne en rond.', 2.5],
        ['Culte', 'Une référence du genre, elle a très bien vieilli.', 5],
        ['Bon divertissement', 'Parfait pour se détendre le soir, sans prise de tête.', 3.5],
    ];

    public function definition(): array
    {
        [$titre, $contenu, $note] = fake()->randomElement(self::AVIS);

        return [
            'oeuvre_id' => Oeuvre::factory(),
            'user_id' => User::factory(),
            'title' => $titre,
            'content' => $contenu,
            'rating' => $note,
        ];
    }
}
