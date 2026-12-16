{{-- Étiquette de formulaire : texte passé en value ou entre les balises --}}
@props(['value' => null])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium']) }}>
    {{ $value ?? $slot }}
</label>