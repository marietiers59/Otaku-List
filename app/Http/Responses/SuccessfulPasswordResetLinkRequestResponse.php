<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse as SuccessfulPasswordResetLinkRequestResponseContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * Réponse après l'envoi du lien de réinitialisation : retour à la connexion avec un message en français.
 */
class SuccessfulPasswordResetLinkRequestResponse implements SuccessfulPasswordResetLinkRequestResponseContract
{
    public function toResponse($request): Response
    {
        $message = 'Un lien de réinitialisation du mot de passe vous a été envoyé par e-mail.';

        return $request->wantsJson()
            ? new JsonResponse(['message' => $message], 200)
            : redirect()->route('login')->with('status', $message);
    }
}
