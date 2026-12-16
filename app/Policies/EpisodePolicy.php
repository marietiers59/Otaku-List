<?php

namespace App\Policies;

use App\Models\Episode;
use App\Models\User;

/** L'administrateur est autorisé avant d'arriver ici, par Gate::before (AppServiceProvider) */
class EpisodePolicy
{
    /** Ajouter : les contributeurs */
    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR);
    }

    /** Modifier : le contributeur qui a créé l'épisode */
    public function update(User $user, Episode $episode): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR) && $episode->user_id === $user->id;
    }

    /** Supprimer : mêmes droits que pour modifier */
    public function delete(User $user, Episode $episode): bool
    {
        return $this->update($user, $episode);
    }
}
