<?php

namespace App\Http\Controllers;

use App\Http\Requests\LectureRequest;
use App\Models\Lecture;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;

/** Lectures en cours (jalon 5, question 3.1) : table pivot lectures entre users et oeuvres */
class LectureController extends Controller
{
    /** Les lectures d'un utilisateur, par titre : des œuvres avec ->lecture->status et ->lecture->personal_note */
    public static function lecturesDe(User $user): Collection
    {
        return $user->lectures()->orderBy('titre')->get();
    }

    public function store(LectureRequest $request): RedirectResponse
    {
        $this->authorize('create', Lecture::class);

        // Toujours la lecture de la personne connectée : user_id ne vient jamais du formulaire
        $request->user()->lectures()->attach(
            $request->validated('oeuvre_id'),
            $request->safe()->only(['status', 'personal_note']),
        );

        return back()->with('success', 'Lecture ajoutée.');
    }

    public function update(LectureRequest $request, Oeuvre $oeuvre, User $user): RedirectResponse
    {
        $this->authorize('update', $this->lecture($oeuvre, $user));

        $user->lectures()->updateExistingPivot($oeuvre->id, $request->safe()->only(['status', 'personal_note']));

        return back()->with('success', 'Lecture modifiée.');
    }

    public function destroy(Oeuvre $oeuvre, User $user): RedirectResponse
    {
        $this->authorize('delete', $this->lecture($oeuvre, $user));

        $user->lectures()->detach($oeuvre->id);

        return back()->with('success', "« {$oeuvre->titre} » a été retirée des lectures.");
    }

    /** La ligne (œuvre, personne) de la table lectures, ou une erreur 404 si elle n'existe pas */
    private function lecture(Oeuvre $oeuvre, User $user): Lecture
    {
        return Lecture::where('oeuvre_id', $oeuvre->id)->where('user_id', $user->id)->firstOrFail();
    }
}
