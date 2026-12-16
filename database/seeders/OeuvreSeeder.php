<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use App\Models\Studio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class OeuvreSeeder extends Seeder
{
    /** Studios cités dans oeuvres.json : nom => [pays, année de création] */
    private const STUDIOS = [
        'Bones' => ['Japon', 1998],
        'David Production' => ['Japon', 2007],
        'Gainax' => ['Japon', 1984],
        'Madhouse' => ['Japon', 1972],
        'MAPPA' => ['Japon', 2011],
        'OLM' => ['Japon', 1994],
        'Production I.G' => ['Japon', 1987],
        'Studio Pierrot' => ['Japon', 1979],
        'Sunrise' => ['Japon', 1972],
        'TOHO Animation Studio' => ['Japon', 2017],
        'Toei Animation' => ['Japon', 1948],
        'ufotable' => ['Japon', 2000],
        'White Fox' => ['Japon', 2007],
        'Wit Studio' => ['Japon', 2012],
    ];

    public function run(): void
    {
        $path = database_path('seeders/data/oeuvres.json');

        if (! File::exists($path)) {
            Oeuvre::factory(20)->create();
            return;
        }

        foreach (json_decode(File::get($path), true) as $donnees) {
            Oeuvre::create($this->versColonnes($donnees));
        }
    }

    /** Le fichier de l'énoncé n'a pas les mêmes clés que la table oeuvres : on les traduit */
    private function versColonnes(array $d): array
    {
        // "Manga / Anime" donne manga, "Anime original / Manga" donne anime : on garde le premier cité
        $posManga = stripos($d['type'], 'manga');
        $posAnime = stripos($d['type'], 'anime');
        $type = $posAnime === false || ($posManga !== false && $posManga < $posAnime) ? 'manga' : 'anime';

        // "Wit Studio / MAPPA" : on rattache l'oeuvre au premier studio cité
        $nom = trim(explode('/', $d['studio_animation'])[0]);
        [$pays, $annee] = self::STUDIOS[$nom];
        $studio = Studio::firstOrCreate(['name' => $nom], ['country' => $pays, 'founded_year' => $annee]);

        return [
            'titre' => $d['titre_francais'],
            'type' => $type,
            'synopsis' => "Titre original : {$d['titre_original']}. Auteur : {$d['auteur']}. Genres : "
                . implode(', ', $d['genre']) . '.',
            'annee' => $d['annee_parution'],
            'status' => array_search($d['statut'], Oeuvre::STATUTS, true),
            'nb_episodes_tomes' => $type === 'manga' ? $d['nombre_tomes'] : $d['nombre_episodes'],
            'studio_id' => $studio->id,
        ];
    }
}
