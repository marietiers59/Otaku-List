<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
// L'administrateur a tous les droits ; pour les autres, null laisse décider la policy ou la gate
        Gate::before(fn (User $user) => $user->hasRole(User::ROLE_ADMINISTRATEUR) ? true : null);
        Gate::define('manage-users', fn (User $user) => false); // seul l'admin, déjà autorisé ci-dessus
    }
}
