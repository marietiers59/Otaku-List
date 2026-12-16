<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Création et modification d'un compte par l'administrateur (les droits sont vérifiés par la gate de la route) */
class UtilisateurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $utilisateur = $this->route('utilisateur');   // null à la création

        // L'administrateur ne peut pas changer son propre rôle : il pourrait se retirer ses droits
        $roles = $utilisateur?->is($this->user()) ? [$utilisateur->role] : User::ROLES;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($utilisateur)],
            'role' => ['required', Rule::in($roles)],
            // obligatoire à la création ; à la modification, vide = on garde le mot de passe actuel
            'password' => [$utilisateur ? 'nullable' : 'required', 'string', Password::default(), 'confirmed'],
        ];
    }
}
