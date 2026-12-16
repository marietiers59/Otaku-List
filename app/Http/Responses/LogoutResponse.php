<?php

namespace App\Http\Responses;

use Laravel\Fortify\Http\Responses\LogoutResponse as FortifyLogoutResponse;

/**
 * Réponse après la déconnexion : celle de Fortify, plus un message de confirmation (#62).
 */
class LogoutResponse extends FortifyLogoutResponse
{
    public function toResponse($request)
    {
        $reponse = parent::toResponse($request);

        // Fortify a déjà vidé la session : le message est rangé dans la nouvelle
        return $request->wantsJson() ? $reponse : $reponse->with('success', 'Vous êtes déconnecté.');
    }
}
