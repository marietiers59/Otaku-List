<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Responses\LoginResponse;
use App\Http\Responses\LogoutResponse;
use App\Http\Responses\RegisterResponse;
use App\Http\Responses\SuccessfulPasswordResetLinkRequestResponse;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse as SuccessfulPasswordResetLinkRequestResponseContract;
use Laravel\Fortify\Fortify;
use Illuminate\Support\HtmlString;

/**
 * Fortify s'occupe de gérer l'authentification.
 * Ce fichier permet la configuration de Fortify
 */
class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Fortify résout le contrat : on lui fournit notre réponse personnalisée
        $this->app->bind(
            SuccessfulPasswordResetLinkRequestResponseContract::class,
            SuccessfulPasswordResetLinkRequestResponse::class
        );

        // Messages de succès après connexion, déconnexion et inscription (#62)
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
        $this->app->bind(RegisterResponseContract::class, RegisterResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
        
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });

        /**
         * On personalise la vue via la méthode Fortify::view()
         * On personnalise la vue de connexion et la vue d’enregistrement d’un utilisateur
         * On redirige les utilisateurs vers les vues auth.login et auth.register pour la connexion et l’inscription
         * On redirige les utilisateurs vers les vues auth.forgot-password et
         * auth.reset-password pour la réinitialisation et suppression du mot de passe
         */
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot-password'));
        Fortify::resetPasswordView(fn ($request) => view('auth.reset-password', ['request' => $request]));

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            // Laravel transmet le jeton, pas l'URL : on construit le lien de réinitialisation
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $salutationHtml = new HtmlString(
                'Peace,<br>' . config('app.name') .
                '<div style="margin-top: 20px; text-align: center;">' .
                '<img src="https://media1.tenor.com/m/Sxwzjt0deq4AAAAd/%E8%B7%B3%E8%88%9E.gif" alt="GIF" style="max-width: 100%; border-radius: 8px;">' .
                '</div>'
            );

            return (new MailMessage)
                ->subject('Réinitialisation de ton mot de passe')
                ->greeting('Yo '.Str::before($notifiable->name, ' ').',')
                ->line('Une demande de réinitialisation de mot de passe a été effectuée pour ton compte.')
                ->action('Réinitialiser le mot de passe', $url)
                ->line('Ce lien de réinitialisation servira plus à rien dans '.config('auth.passwords.users.expire').' minutes.')
                ->line('Si t\'es pas à l\'origine de cette demande, aucune action n\'est requise. Mais fais gaffe on essaye de te chourrer ton compte je crois.')
                ->salutation($salutationHtml);
        });
    }
}
