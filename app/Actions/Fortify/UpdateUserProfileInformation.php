<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

/**
 * Fortify s'occupe de gérer l'authentification.
 * On écrit ici le fonctionnement/la logique nécessaire pour modifier les informations d'un utilisateur
 */
class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ], [
            'prenom.required' => 'Veuillez indiquer votre prénom.',
            'prenom.max' => 'Le prénom ne doit pas dépasser :max caractères.',
            'nom.required' => 'Veuillez indiquer votre nom.',
            'nom.max' => 'Le nom ne doit pas dépasser :max caractères.',
            'email.required' => 'Veuillez indiquer une adresse e-mail.',
            'email.email' => "L'adresse e-mail n'est pas valide.",
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        ])->validateWithBag('updateProfileInformation');

        // Comme à l'inscription (CreateNewUser, ligne 62) : prénom et nom réunis dans name
        $input['name'] = Str::of($input['prenom'].' '.$input['nom'])->squish()->lower()->title()->toString();

        if ($input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $user->forceFill([
                'name' => $input['name'],
                'email' => $input['email'],
            ])->save();
        }
    }

    /**
     * Update the given verified user's profile information.
     * Check if the email is verified (it's not a bot)
     *
     * @param  array<string, string>  $input
     */
    protected function updateVerifiedUser(User $user, array $input): void
    {
        $user->forceFill([
            'name' => $input['name'],
            'email' => $input['email'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
