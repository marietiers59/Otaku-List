{{-- Page affichée quand une policy ou une gate refuse l'action (#63) : le code 403 reste, mais avec le layout du site --}}
<x-layouts.app>
    <x-partials.alert type="error" title="Accès refusé" class="mb-4">
        Vous n'avez pas les droits pour cette action.
    </x-partials.alert>

    <div class="flex gap-4">
        <a href="{{ url()->previous() }}" class="text-blue-600 hover:underline">
            <i class="fa-solid fa-arrow-left"></i> Revenir à la page précédente
        </a>
        <a href="{{ route('oeuvres.index') }}" class="text-blue-600 hover:underline">Voir les œuvres</a>
    </div>
</x-layouts.app>
