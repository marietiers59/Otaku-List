<?php

namespace App\Policies;

use App\Models\Lecture;
use App\Models\User;

/** L'administrateur est autorisé avant d'arriver ici, par Gate::before (AppServiceProvider) */
class LecturePolicy
{
    /** Ajouter une lecture : toute personne connectée */
    public function create(User $user): bool
    {
        return true;
    }

    /** Voir une lecture : seulement les siennes */
    public function view(User $user, Lecture $lecture): bool
    {
        return $lecture->user_id === $user->id;
    }

    /** Modifier : mêmes droits que pour voir */
    public function update(User $user, Lecture $lecture): bool
    {
        return $this->view($user, $lecture);
    }

    /** Supprimer : mêmes droits que pour voir */
    public function delete(User $user, Lecture $lecture): bool
    {
        return $this->view($user, $lecture);
    }
}
