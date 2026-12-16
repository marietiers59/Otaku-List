<?php

namespace App\Http\Responses;

use Illuminate\Support\Str;
use Laravel\Fortify\Http\Responses\LoginResponse as FortifyLoginResponse;

/**
 * Réponse après la connexion : celle de Fortify, plus un message de bienvenue (#62).
 */
class LoginResponse extends FortifyLoginResponse
{
    public function toResponse($request)
    {
        $reponse = parent::toResponse($request);

        // Une requête JSON n'affiche pas de page : pas de message flash
        if ($request->wantsJson()) {
            return $reponse;
        }

        return $reponse->with('success', 'Bienvenue, '.Str::before($request->user()->name, ' ').' !');
    }
}
