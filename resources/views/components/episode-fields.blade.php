{{-- Champs d'un épisode, partagés par les formulaires d'ajout et de modification --}}
@props(['episode' => null])

<div>
    <x-label for="episode_number" value="Numéro" />
    <x-input id="episode_number" name="episode_number" type="number" min="1"
             :value="old('episode_number', $episode?->episode_number)" required />
</div>

<div>
    <x-label for="title" value="Titre" />
    <x-input id="title" name="title" type="text" maxlength="255"
             :value="old('title', $episode?->title)" required />
</div>

<div>
    <x-label for="release_date" value="Date de sortie (facultatif)" />
    <x-input id="release_date" name="release_date" type="date"
             :value="old('release_date', $episode?->release_date?->format('Y-m-d'))" />
</div>
