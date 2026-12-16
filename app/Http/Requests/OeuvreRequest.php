<?php

namespace App\Http\Requests;

use App\Models\Oeuvre;
use Illuminate\Foundation\Http\FormRequest;

/** Règles de validation d'une œuvre, communes à la création (store) et à la modification (update) */
class OeuvreRequest extends FormRequest
{
    /** Les droits sont vérifiés par OeuvrePolicy dans le contrôleur : ici, on laisse passer */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:' . implode(',', array_keys(Oeuvre::TYPES))],
            'synopsis' => ['required', 'string'],
            'annee' => ['required', 'integer', 'between:1900,2100'],
            'status' => ['required', 'in:' . implode(',', array_keys(Oeuvre::STATUTS))],
            'nb_episodes_tomes' => ['nullable', 'integer', 'min:1'],
            'studio_id' => ['nullable', 'exists:studios,id'],
            'image' => ['nullable', 'url', 'max:255'],
            'image_fichier' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'note' => ['required', 'numeric', 'between:0,5'],
        ];
    }
}
