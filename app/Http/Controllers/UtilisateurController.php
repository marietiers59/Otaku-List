<?php

namespace App\Http\Controllers;

use App\Http\Requests\UtilisateurRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Gestion des comptes, réservée à l'administrateur (gate manage-users sur la route) */
class UtilisateurController extends Controller
{
    public function index(): View
    {
        return view('utilisateurs.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('utilisateurs.create');
    }

    public function store(UtilisateurRequest $request): RedirectResponse
    {
        // role n'est pas dans $fillable (pour qu'on ne puisse pas se l'attribuer à l'inscription) : forceFill
        (new User)->forceFill($request->validated())->save();

        return redirect()->route('utilisateurs.index')->with('success', 'Compte créé.');
    }

    public function edit(User $utilisateur): View
    {
        return view('utilisateurs.edit', ['utilisateur' => $utilisateur]);
    }

    public function update(UtilisateurRequest $request, User $utilisateur): RedirectResponse
    {
        // Mot de passe laissé vide : il n'est pas modifié
        $donnees = array_filter($request->validated(), fn ($valeur) => $valeur !== null);
        $utilisateur->forceFill($donnees)->save();

        return redirect()->route('utilisateurs.index')->with('success', 'Compte modifié.');
    }

    public function destroy(Request $request, User $utilisateur): RedirectResponse
    {
        if ($utilisateur->is($request->user())) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')->with('success', 'Compte supprimé.');
    }
}
