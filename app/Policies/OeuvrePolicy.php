<?php

namespace App\Policies;

use App\Models\Oeuvre;
use App\Models\User;

/** L'administrateur est autorisé avant d'arriver ici, par Gate::before (AppServiceProvider) */
class OeuvrePolicy
{
    /** Ajouter, modifier, supprimer : les contributeurs */
    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR);
    }

    public function update(User $user, Oeuvre $oeuvre): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR);
    }

    public function delete(User $user, Oeuvre $oeuvre): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR);
    }
}
