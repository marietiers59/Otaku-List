<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvisRequest;
use App\Models\Avis;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;

/** Avis des utilisateurs sur les œuvres (jalon 5, question 4.1) : table pivot avis entre users et oeuvres */
class AvisController extends Controller
{
    /** Les avis d'une œuvre, du plus récent au plus ancien, avec leur auteur */
    public static function avisSur(Oeuvre $oeuvre): Collection
    {
        return Avis::with('user')->where('oeuvre_id', $oeuvre->id)->latest()->get();
    }

    /** Les avis d'un utilisateur, du plus récent au plus ancien, avec l'œuvre concernée */
    public static function avisDe(User $user): Collection
    {
        return Avis::with('oeuvre')->where('user_id', $user->id)->latest()->get();
    }

    public function store(AvisRequest $request, Oeuvre $oeuvre): RedirectResponse
    {
        $this->authorize('create', Avis::class);

        // L'auteur est la personne connectée et l'œuvre vient de l'adresse : jamais du formulaire
        $request->user()->avis()->attach($oeuvre->id, $request->validated());

        return redirect()->route('oeuvres.show', $oeuvre)->with('success', 'Merci, votre avis est publié.');
    }

    public function update(AvisRequest $request, Oeuvre $oeuvre, User $user): RedirectResponse
    {
        $this->authorize('update', $this->avis($oeuvre, $user));

        $user->avis()->updateExistingPivot($oeuvre->id, $request->validated());

        return back()->with('success', 'Avis modifié.');
    }

    public function destroy(Oeuvre $oeuvre, User $user): RedirectResponse
    {
        $this->authorize('delete', $this->avis($oeuvre, $user));

        $user->avis()->detach($oeuvre->id);

        return back()->with('success', 'Avis supprimé.');
    }

    /** La ligne (œuvre, personne) de la table avis, ou une erreur 404 si elle n'existe pas */
    private function avis(Oeuvre $oeuvre, User $user): Avis
    {
        return Avis::where('oeuvre_id', $oeuvre->id)->where('user_id', $user->id)->firstOrFail();
    }
}
