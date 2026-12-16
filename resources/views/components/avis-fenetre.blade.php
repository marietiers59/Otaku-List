{{-- Fenêtre de dépôt d'un avis sur une œuvre ; s'affiche quand la variable Alpine nommée dans « ouverte » vaut true --}}
@props(['oeuvre', 'ouverte'])

<x-fenetre-modale :ouverte="$ouverte" :titre="'Mon avis sur « ' . $oeuvre->titre . ' »'">
    <form method="POST" action="{{ route('avis.store', $oeuvre) }}" class="space-y-4">
        @csrf
        <x-avis-fields :prefixe="'nouvel_avis_' . $oeuvre->id" />
        <div class="flex justify-end gap-2">
            <button type="button" @click="{{ $ouverte }} = false" class="rounded border px-4 py-2">Annuler</button>
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Publier</button>
        </div>
    </form>
</x-fenetre-modale>
