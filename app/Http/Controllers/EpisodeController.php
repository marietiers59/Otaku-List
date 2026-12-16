<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Oeuvre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EpisodeController extends Controller
{
    public function create(Oeuvre $oeuvre): View
    {
        $this->authorize('create', Episode::class);

        return view('episodes.create', ['oeuvre' => $oeuvre]);
    }

    public function store(Request $request, Oeuvre $oeuvre): RedirectResponse
    {
        $this->authorize('create', Episode::class);

        $donnees = $request->validate($this->regles($oeuvre->id), $this->messages());
        $donnees['user_id'] = $request->user()->id;   // l'auteur = la personne connectée
        $episode = $oeuvre->episodes()->create($donnees);   // l'œuvre vient de l'adresse : oeuvre_id est rempli par la relation

        return redirect()->route('episodes.show', $episode)->with('success', 'Épisode ajouté.');
    }

    public function show(Episode $episode): View
    {
        // Chargement anticipé des relations : une requête pour l'œuvre, une pour l'auteur
        $episode->load(['oeuvre', 'user']);

        return view('episodes.show', ['episode' => $episode]);
    }

    public function edit(Episode $episode): View
    {
        $this->authorize('update', $episode);

        return view('episodes.edit', ['episode' => $episode]);
    }

    public function update(Request $request, Episode $episode): RedirectResponse
    {
        $this->authorize('update', $episode);

        $episode->update($request->validate($this->regles($episode->oeuvre_id, $episode), $this->messages()));

        return redirect()->route('episodes.show', $episode)->with('success', 'Épisode modifié.');
    }

    public function destroy(Episode $episode): RedirectResponse
    {
        $this->authorize('delete', $episode);

        $oeuvreId = $episode->oeuvre_id;
        $episode->delete();

        return redirect()->route('oeuvres.show', $oeuvreId)->with('success', 'Épisode supprimé.');
    }

    /**
     * Règles communes à la création et à la modification.
     * $episode n'est renseigné qu'à la modification : la règle d'unicité l'ignore,
     * sinon l'épisode serait en conflit avec lui-même quand on garde son numéro.
     */
    private function regles(int $oeuvreId, ?Episode $episode = null): array
    {
        return [
            'episode_number' => [
                'required', 'integer', 'min:1',
                // unique parmi les épisodes de la même œuvre seulement
                Rule::unique('episodes')->where('oeuvre_id', $oeuvreId)->ignore($episode),
            ],
            'title' => ['required', 'string', 'max:255'],
            'release_date' => ['nullable', 'date'],
        ];
    }

    private function messages(): array
    {
        return ['episode_number.unique' => 'Cette œuvre a déjà un épisode portant ce numéro.'];
    }
}
