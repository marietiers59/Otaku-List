{{-- Champ de saisie : classes par défaut, sauf pour les cases à cocher --}}
@props(['disabled' => false])

@php($estCase = in_array($attributes->get('type'), ['checkbox', 'radio']))

<input @disabled($disabled) {{ $attributes->merge(['class' => $estCase
    ? 'rounded border-gray-300'
    : 'mt-1 w-full rounded border border-gray-300 p-2']) }}>