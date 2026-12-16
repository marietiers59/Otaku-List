<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Oeuvre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GenreOeuvreSeeder extends Seeder
{
    /** oeuvres.json écrit le même genre de deux façons : nom du fichier => nom en base */
    private const ALIAS = ['Supernaturel' => 'Surnaturel'];

    public function run(): void
    {
        // Annuaire nom => id : une seule requête au lieu d'une par genre
        $genres = Genre::pluck('id', 'name');
        $lignes = [];
        $path = database_path('seeders/data/oeuvres.json');

        if (File::exists($path)) {
            // Les vrais genres de chaque œuvre, retrouvée par son titre
            foreach (json_decode(File::get($path), true) as $donnees) {
                $oeuvre = Oeuvre::where('titre', $donnees['titre_francais'])->first();

                foreach ($oeuvre ? $donnees['genre'] : [] as $nom) {
                    $nom = self::ALIAS[$nom] ?? $nom;
                    if (isset($genres[$nom])) {
                        $lignes[] = ['genre_id' => $genres[$nom], 'oeuvre_id' => $oeuvre->id];
                    }
                }
            }
        } else {
            // Sans le fichier, les œuvres sont inventées : 1 à 3 genres au hasard
            foreach (Oeuvre::all() as $oeuvre) {
                foreach ($genres->random(rand(1, 3)) as $genreId) {
                    $lignes[] = ['genre_id' => $genreId, 'oeuvre_id' => $oeuvre->id];
                }
            }
        }

        // Pas de modèle pour la table pivot : on écrit directement dedans
        DB::table('genre_oeuvre')->insertOrIgnore($lignes);
    }
}
