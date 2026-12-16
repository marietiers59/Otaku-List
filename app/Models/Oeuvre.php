<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Oeuvre extends Model
{
    use HasFactory;

    /** Valeur en base => libellé affiché */
    public const TYPES = [
        'anime' => 'Anime',
        'manga' => 'Manga',
    ];

    /** Valeur en base => libellé affiché */
    public const STATUTS = [
        'en_cours' => 'En cours',
        'termine' => 'Terminé',
        'a_venir' => 'À venir',
    ];

    /** Dossier du disque « public » où sont rangées les images envoyées */
    public const DOSSIER_IMAGES = 'medias';

    protected $fillable = [
        'titre',
        'type',
        'synopsis',
        'annee',
        'status',
        'nb_episodes_tomes',
        'image',
        'note',
        'studio_id',
    ];

    protected $casts = [
        'note' => 'float',
    ];

    /** Oeuvre::filtre('termine', 2020, 'manga') : chaque critère ne s'applique que s'il est renseigné */
    public function scopeFiltre(Builder $query, ?string $status, ?int $annee, ?string $type = null): void
    {
        $query
            ->when($type, fn (Builder $q) => $q->where('type', $type))
            ->when($status, fn (Builder $q) => $q->where('status', $status))
            ->when($annee, fn (Builder $q) => $q->where('annee', $annee));
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    /** Les épisodes de l'œuvre, dans l'ordre : $oeuvre->episodes */
    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderBy('episode_number');
    }

    /** Les genres de l'œuvre : $oeuvre->genres */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    /** Les auteurs des avis, du plus récent au plus ancien : $auteur->avis->title */
    public function avis(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'avis')
            ->using(Avis::class)
            ->as('avis')
            ->withPivot('title', 'content', 'rating')
            ->withTimestamps()
            ->orderByPivot('created_at', 'desc');
    }

    /** Les personnes qui lisent l'œuvre : $lecteur->lecture->status */
    public function lecteurs(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lectures')
            ->using(Lecture::class)
            ->as('lecture')
            ->withPivot('status', 'personal_note')
            ->withTimestamps();
    }

    /** Vrai si l'image est un fichier de notre disque (et non une adresse http) */
    public function aImageLocale(): bool
    {
        return filled($this->image) && ! str_starts_with($this->image, 'http');
    }

    /** Efface le fichier de l'image s'il est local : sans effet pour une adresse externe ou sans image */
    public function supprimerImageLocale(): void
    {
        if ($this->aImageLocale()) {
            Storage::disk('public')->delete($this->image);
        }
    }

    /**
     * URL de l'image, utilisable dans les vues avec $oeuvre->image_url :
     * lien externe (commence par http), fichier du disque public, ou image par défaut.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            blank($this->image) => asset('images/oeuvre-defaut.svg'),
            str_starts_with($this->image, 'http') => $this->image,
            default => asset('storage/' . $this->image),
        });
    }
}
