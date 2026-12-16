<?php

namespace App\Http\Requests;

use App\Models\Oeuvre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Cookie;

/**
 * Filtre de la liste des œuvres (#8) : lecture dans l'URL ou dans le cookie, puis mémorisation.
 * Aucune règle de validation : sur une page en GET, un échec redirigerait vers la même page, en boucle.
 * Les valeurs invalides sont donc simplement ignorées par filtres().
 */
class FiltreOeuvreRequest extends FormRequest
{
    private const COOKIE = 'filtre_oeuvres';
    private const DUREE_MINUTES = 60 * 24 * 30;   // 30 jours

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, never> */
    public function rules(): array
    {
        return [];
    }

    /** Le filtre à appliquer : celui de l'URL, sinon celui mémorisé dans le cookie */
    public function filtres(): array
    {
        $source = $this->hasAny(['type', 'status', 'annee'])
            ? $this->query()
            : (json_decode($this->cookie(self::COOKIE, '[]'), true) ?: []);

        return [
            'type' => in_array($source['type'] ?? null, array_keys(Oeuvre::TYPES), true) ? $source['type'] : null,
            'status' => in_array($source['status'] ?? null, array_keys(Oeuvre::STATUTS), true) ? $source['status'] : null,
            'annee' => filter_var($source['annee'] ?? null, FILTER_VALIDATE_INT) ?: null,
        ];
    }

    /**
     * Laravel appelle cette méthode quand la requête est valide (ici, toujours) :
     * on mémorise le filtre 30 jours, ou on efface le cookie s'il est vide.
     */
    protected function passedValidation(): void
    {
        $filtres = $this->filtres();

        if (array_filter($filtres)) {
            Cookie::queue(self::COOKIE, json_encode($filtres), self::DUREE_MINUTES);
        } else {
            Cookie::queue(Cookie::forget(self::COOKIE));
        }
    }
}
