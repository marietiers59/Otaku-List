<?php

namespace App\Http\Responses;

use Illuminate\Support\Str;
use Laravel\Fortify\Http\Responses\RegisterResponse as FortifyRegisterResponse;

/**
 * Réponse après l'inscription : celle de Fortify, plus un message de confirmation (#62).
 */
class RegisterResponse extends FortifyRegisterResponse
{
    public function toResponse($request)
    {
        $reponse = parent::toResponse($request);

        if ($request->wantsJson()) {
            return $reponse;
        }

        // Fortify connecte le nouveau compte avant de répondre : on peut lire son prénom
        return $reponse->with('success', 'Votre compte a été créé. Bienvenue, '.Str::before($request->user()->name, ' ').' !');
    }
}
