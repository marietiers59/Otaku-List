<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Rôles possibles, stockés dans la colonne role (valeurs de l'énoncé du jalon 3) */
    public const ROLE_USER = 'user';
    public const ROLE_CONTRIBUTEUR = 'contributeur';
    public const ROLE_ADMINISTRATEUR = 'administrateur';

    public const ROLES = [self::ROLE_USER, self::ROLE_CONTRIBUTEUR, self::ROLE_ADMINISTRATEUR];

    /** Libellés des rôles affichés à l'écran */
    public const LIBELLES_ROLES = [
        self::ROLE_USER => 'Utilisateur',
        self::ROLE_CONTRIBUTEUR => 'Contributeur',
        self::ROLE_ADMINISTRATEUR => 'Administrateur',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Vrai si l'utilisateur a ce rôle. Exemple : $user->hasRole(User::ROLE_CONTRIBUTEUR) */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /** Les épisodes créés par ce compte : $user->episodes */
    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    /** Les œuvres que j'ai notées : $oeuvre->avis->rating */
    public function avis(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'avis')
            ->using(Avis::class)
            ->as('avis')
            ->withPivot('title', 'content', 'rating')
            ->withTimestamps();
    }

    /** Mes lectures : $oeuvre->lecture->status */
    public function lectures(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'lectures')
            ->using(Lecture::class)
            ->as('lecture')
            ->withPivot('status', 'personal_note')
            ->withTimestamps();
    }
}
