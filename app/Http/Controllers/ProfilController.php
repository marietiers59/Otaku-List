<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class ProfilController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $lectures = LectureController::lecturesDe($user);

        return view('profil.show', [
            'user' => $user,
            'lectures' => $lectures,
            // Fenêtre d'ajout : seulement les œuvres qui ne sont pas déjà dans les lectures
            'oeuvresAAjouter' => Oeuvre::whereNotIn('id', $lectures->pluck('id'))->orderBy('titre')->get(['id', 'titre']),
            'avis' => AvisController::avisDe($user),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    /** La validation et l'enregistrement sont confiés à l'action Fortify UpdateUserProfileInformation */
    public function update(Request $request, UpdatesUserProfileInformation $miseAJour): RedirectResponse
    {
        $miseAJour->update($request->user(), $request->only('prenom', 'nom', 'email'));

        return redirect()->route('profil.show')->with('success', 'Votre profil a été mis à jour.');
    }
}
