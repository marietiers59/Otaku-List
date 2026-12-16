<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** Règles de validation d'un avis, communes au dépôt (store) et à la modification (update) */
class AvisRequest extends FormRequest
{
    /** Les droits sont vérifiés par AvisPolicy dans le contrôleur : ici, on laisse passer */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'numeric', 'between:0,5'],
        ];
    }

    /** Au dépôt : un seul avis par personne et par œuvre (la clé primaire de la table le garantit aussi) */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $oeuvre = $this->route('oeuvre');

                if ($this->isMethod('post') && $this->user()->avis()->whereKey($oeuvre->id)->exists()) {
                    $validator->errors()->add('title', 'Vous avez déjà donné votre avis sur cette œuvre : modifiez-le plutôt.');
                }
            },
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['title' => 'titre', 'content' => 'commentaire', 'rating' => 'note'];
    }
}
