<?php

namespace App\Http\Requests;

use App\Models\Lecture;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Règles de validation d'une lecture, communes à l'ajout (store) et à la modification (update) */
class LectureRequest extends FormRequest
{
    /** Les droits sont vérifiés par LecturePolicy dans le contrôleur : ici, on laisse passer */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $regles = [
            'status' => ['required', Rule::in(array_keys(Lecture::STATUTS))],
            'personal_note' => ['nullable', 'string', 'max:1000'],
        ];

        // À l'ajout seulement : une œuvre qui existe et qui n'est pas déjà dans les lectures de la personne
        if ($this->isMethod('post')) {
            $regles['oeuvre_id'] = [
                'required', 'exists:oeuvres,id',
                Rule::unique('lectures')->where('user_id', $this->user()->id),
            ];
        }

        return $regles;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['oeuvre_id.unique' => 'Cette œuvre est déjà dans vos lectures : modifiez-la plutôt.'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['oeuvre_id' => 'œuvre', 'status' => 'statut', 'personal_note' => 'note personnelle'];
    }
}
