{{-- Champs d'une lecture, partagés par les fenêtres d'ajout et de modification ; le préfixe rend les id uniques sur la page --}}
@props(['lecture' => null, 'prefixe' => 'lecture'])
@use('App\Models\Lecture')

<div>
    <x-label for="{{ $prefixe }}_status" value="Statut" />
    <select id="{{ $prefixe }}_status" name="status" required class="mt-1 w-full rounded border border-gray-300 p-2">
        @foreach (Lecture::STATUTS as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected(($lecture?->status ?? 'a_voir') === $valeur)>{{ $libelle }}</option>
        @endforeach
    </select>
</div>

<div>
    <x-label for="{{ $prefixe }}_note" value="Note personnelle (texte privé, facultatif)" />
    <textarea id="{{ $prefixe }}_note" name="personal_note" rows="3" maxlength="1000"
              class="mt-1 w-full rounded border border-gray-300 p-2">{{ $lecture?->personal_note }}</textarea>
</div>
