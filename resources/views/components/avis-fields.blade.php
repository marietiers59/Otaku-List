{{-- Champs d'un avis, partagés par les fenêtres de dépôt et de modification ; le préfixe rend les id uniques sur la page --}}
@props(['avis' => null, 'prefixe' => 'avis'])

<div>
    <x-label for="{{ $prefixe }}_title" value="Titre" />
    <x-input id="{{ $prefixe }}_title" name="title" type="text" maxlength="255"
             :value="$avis ? $avis->title : old('title')" required />
</div>

<div>
    <x-label for="{{ $prefixe }}_rating" value="Note sur 5" />
    <x-input id="{{ $prefixe }}_rating" name="rating" type="number" min="0" max="5" step="0.5"
             :value="$avis ? $avis->rating : old('rating')" required />
</div>

<div>
    <x-label for="{{ $prefixe }}_content" value="Commentaire" />
    <textarea id="{{ $prefixe }}_content" name="content" rows="4" maxlength="2000" required
              class="mt-1 w-full rounded border border-gray-300 p-2">{{ $avis ? $avis->content : old('content') }}</textarea>
</div>
