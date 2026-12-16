<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

/**
 * Fortify s'occupe de gérer l'authentification.
 * On écrit ici le fonctionnement/la logique nécessaire pour créer un nouvel utilisateur
 */
class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Valide l'inscription et crée l'utilisateur.
     * Le prénom et le nom saisis sont combinés dans le champ name (ex. « Marie Tiers »).
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], [
            'prenom.required' => 'Veuillez indiquer votre prénom.',
            'prenom.max' => 'Le prénom ne doit pas dépasser :max caractères.',
            'nom.required' => 'Veuillez indiquer votre nom.',
            'nom.max' => 'Le nom ne doit pas dépasser :max caractères.',
            'email.required' => 'Veuillez indiquer une adresse e-mail.',
            'email.email' => "L'adresse e-mail n'est pas valide.",
            'email.max' => "L'adresse e-mail ne doit pas dépasser :max caractères.",
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Veuillez indiquer un mot de passe.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ], [
            'prenom' => 'prénom',
            'nom' => 'nom',
            'email' => 'adresse e-mail',
            'password' => 'mot de passe',
        ])->validate();

        return User::create([
            'name' => Str::of($input['prenom'].' '.$input['nom'])->squish()->lower()->title()->toString(),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
