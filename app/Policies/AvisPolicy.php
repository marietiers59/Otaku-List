<?php

namespace App\Policies;

use App\Models\Avis;
use App\Models\User;

/** L'administrateur est autorisé avant d'arriver ici, par Gate::before (AppServiceProvider) */
class AvisPolicy
{
    /** Voir les avis : tout le monde, même sans compte (?User) */
    public function view(?User $user, Avis $avis): bool
    {
        return true;
    }

    /** Déposer un avis : toute personne connectée */
    public function create(User $user): bool
    {
        return true;
    }

    /** Modifier : l'auteur de l'avis */
    public function update(User $user, Avis $avis): bool
    {
        return $avis->user_id === $user->id;
    }

    /** Supprimer : mêmes droits que pour modifier */
    public function delete(User $user, Avis $avis): bool
    {
        return $this->update($user, $avis);
    }
}
