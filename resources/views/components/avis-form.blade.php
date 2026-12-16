{{-- Bouton « Donner mon avis » et sa fenêtre de dépôt, sur la fiche d'une œuvre (jalon 5, question 4.1) --}}
@props(['oeuvre'])

<div x-data="{ ouverte: false }">
    <button type="button" @click="ouverte = true"
            class="rounded bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700">
        <i class="fa-solid fa-comment"></i> Donner mon avis
    </button>

    <x-avis-fenetre :oeuvre="$oeuvre" ouverte="ouverte" />
</div>
