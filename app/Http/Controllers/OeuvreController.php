<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiltreOeuvreRequest;
use App\Http\Requests\OeuvreRequest;
use App\Models\Oeuvre;
use App\Models\Studio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Arr;

class OeuvreController extends Controller implements HasMiddleware
{
    /**
     * Les droits sont déclarés ici, une seule fois : OeuvrePolicy décide, l'administrateur passe par Gate::before.
     * La route show n'a pas de règle : la fiche est publique, comme la liste (remarque de l'oral du 10/12).
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:create,' . Oeuvre::class, only: ['create', 'store']),
            new Middleware('can:update,oeuvre', only: ['edit', 'update']),
            new Middleware('can:delete,oeuvre', only: ['destroy']),
        ];
    }

    public function index(FiltreOeuvreRequest $request): View
    {
        $filtres = $request->filtres();

        return view('oeuvres.index', [
            'oeuvres' => Oeuvre::with('studio')->filtre($filtres['status'], $filtres['annee'], $filtres['type'])->orderBy('titre')->get(),
            'annees' => Oeuvre::orderByDesc('annee')->distinct()->pluck('annee'),
            'filtres' => $filtres,
        ]);
    }

    public function show(Oeuvre $oeuvre): View
    {
        // Chargement anticipé : le studio (avec son nombre d'œuvres) et les épisodes, sans requête de plus dans la vue
        $oeuvre->load([
            'studio' => fn ($requete) => $requete->withCount('oeuvres'),
            'episodes',
        ]);

        return view('oeuvres.show', ['oeuvre' => $oeuvre, 'avis' => AvisController::avisSur($oeuvre)]);
    }

    public function create(): View
    {
        return view('oeuvres.create', ['studios' => Studio::orderBy('name')->get()]);
    }

    public function store(OeuvreRequest $request): RedirectResponse
    {
        Oeuvre::create($this->donnees($request));

        return redirect()->route('oeuvres.index')->with('success', 'Oeuvre créée avec succès.');
    }

    public function edit(Oeuvre $oeuvre): View
    {
        return view('oeuvres.edit', ['oeuvre' => $oeuvre, 'studios' => Studio::orderBy('name')->get()]);
    }

    public function update(OeuvreRequest $request, Oeuvre $oeuvre): RedirectResponse
    {
        $oeuvre->update($this->donnees($request, $oeuvre));

        return redirect()->route('oeuvres.show', $oeuvre)->with('success', 'Oeuvre modifiée avec succès.');
    }

    public function destroy(Oeuvre $oeuvre): RedirectResponse
    {
        $oeuvre->supprimerImageLocale();   // sinon le fichier reste sur le disque
        $oeuvre->delete();

        return redirect()->route('oeuvres.index')->with('success', "L'oeuvre « {$oeuvre->titre} » a été supprimée.");
    }

    /**
     * Données validées prêtes pour create() / update().
     * Les deux champs du formulaire pour l'image sont remplacés par la seule colonne « image ».
     */
    private function donnees(OeuvreRequest $request, ?Oeuvre $oeuvre = null): array
    {
        $donnees = Arr::except($request->validated(), ['image', 'image_fichier']);

        return $donnees + $this->image($request, $oeuvre);
    }

    /**
     * Valeur de la colonne « image » d'après le formulaire, par ordre de priorité :
     * un fichier envoyé, une adresse saisie, la case « supprimer ».
     * Sinon on ne renvoie rien : l'image actuelle est conservée.
     */
    private function image(OeuvreRequest $request, ?Oeuvre $oeuvre): array
    {
        if ($request->hasFile('image_fichier')) {
            $oeuvre?->supprimerImageLocale();   // l'ancien fichier ne sert plus
            return ['image' => $request->file('image_fichier')->store(Oeuvre::DOSSIER_IMAGES, 'public')];
        }

        if ($request->filled('image')) {
            $oeuvre?->supprimerImageLocale();
            return ['image' => $request->input('image')];
        }

        if ($request->boolean('supprimer_image')) {
            $oeuvre?->supprimerImageLocale();
            return ['image' => null];
        }

        return [];
    }
}
