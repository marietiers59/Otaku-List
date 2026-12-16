@use('App\Models\Episode')
@use('App\Models\Oeuvre')
<x-layouts.app>
    <a href="{{ route('oeuvres.index') }}" class="text-blue-600 underline">
        <i class="fa-solid fa-arrow-left"></i> Retour à la liste
    </a>

    <div class="mt-4 grid gap-6 md:grid-cols-3">
        <div>
            <x-oeuvre-image :oeuvre="$oeuvre" class="shadow" />
        </div>

        <div class="md:col-span-2 space-y-2">
            <h1 class="text-3xl font-bold">{{ $oeuvre->titre }}</h1>
            @can('update', $oeuvre)
                <div class="flex gap-2">
                    <a href="{{ route('oeuvres.edit', $oeuvre) }}" class="inline-block rounded border px-3 py-1 text-sm">
                        <i class="fa-solid fa-pen"></i> Modifier
                    </a>
                    <x-oeuvre-delete :oeuvre="$oeuvre" />
                </div>
            @endcan
            @can('create', Episode::class)
                <a href="{{ route('oeuvres.episodes.create', $oeuvre) }}" class="inline-block rounded bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700">
                    <i class="fa-solid fa-plus"></i> Ajouter un épisode
                </a>
            @endcan
            <p><span class="font-medium">Type :</span> {{ Oeuvre::TYPES[$oeuvre->type] ?? $oeuvre->type }}</p>
            <p><span class="font-medium">Année :</span> {{ $oeuvre->annee }}</p>
            <p><span class="font-medium">Statut :</span> {{ Oeuvre::STATUTS[$oeuvre->status] ?? $oeuvre->status }}</p>
            <p><span class="font-medium">Épisodes ou tomes :</span> {{ $oeuvre->nb_episodes_tomes ?? 'non renseigné' }}</p>
            <p><span class="font-medium">Note :</span> {{ $oeuvre->note }}/5</p>
            <h2 class="pt-4 text-lg font-semibold">Synopsis</h2>
            <p class="text-gray-700">{{ $oeuvre->synopsis }}</p>
            <x-studio :studio="$oeuvre->studio" class="mt-4" />
        </div>
    </div>

    <x-episode-list :episodes="$oeuvre->episodes" />

    <x-liste-avis :avis="$avis" :oeuvre="$oeuvre" />
</x-layouts.app>
