{{-- Un avis : titre, note, date, commentaire ; l'auteur (fiche d'une œuvre) ou l'œuvre (profil) ; modifier et supprimer pour son auteur --}}
@props(['avis', 'surProfil' => false])

<article x-data="{ modifier: false, supprimer: false }" {{ $attributes->merge(['class' => 'rounded bg-white p-4 shadow']) }}>
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h3 class="font-semibold">{{ $avis->title }}</h3>
        <span class="font-medium text-amber-600"><i class="fa-solid fa-star"></i> {{ $avis->rating }}/5</span>
    </div>
    <p class="mt-1 text-sm text-gray-500">
        @if ($surProfil)
            Sur <a href="{{ route('oeuvres.show', $avis->oeuvre_id) }}" class="text-blue-600 underline">{{ $avis->oeuvre->titre }}</a>,
        @else
            Par {{ $avis->user->name }},
        @endif
        le {{ $avis->created_at->format('d/m/Y') }}
    </p>
    <p class="mt-2 text-gray-700">{{ $avis->content }}</p>

    @canany(['update', 'delete'], $avis)
        <div class="mt-3 flex gap-2">
            @can('update', $avis)
                <button type="button" @click="modifier = true" class="rounded border px-3 py-1 text-sm">
                    <i class="fa-solid fa-pen"></i> Modifier
                </button>
            @endcan
            @can('delete', $avis)
                <button type="button" @click="supprimer = true"
                        class="rounded border border-red-600 px-3 py-1 text-sm text-red-600 hover:bg-red-50">
                    <i class="fa-solid fa-trash"></i> Supprimer
                </button>
            @endcan
        </div>

        <x-fenetre-modale ouverte="modifier" titre="Modifier l'avis">
            <form method="POST" action="{{ route('avis.update', [$avis->oeuvre_id, $avis->user_id]) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-avis-fields :avis="$avis" :prefixe="'avis_' . $avis->oeuvre_id . '_' . $avis->user_id" />
                <div class="flex justify-end gap-2">
                    <button type="button" @click="modifier = false" class="rounded border px-4 py-2">Annuler</button>
                    <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Enregistrer</button>
                </div>
            </form>
        </x-fenetre-modale>

        <x-fenetre-modale ouverte="supprimer" titre="Supprimer l'avis">
            <p class="mb-4">Supprimer l'avis « {{ $avis->title }} » ? Cette action est définitive.</p>
            <div class="flex justify-end gap-2">
                <button type="button" @click="supprimer = false" class="rounded border px-4 py-2">Annuler</button>
                <form method="POST" action="{{ route('avis.destroy', [$avis->oeuvre_id, $avis->user_id]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-700">Supprimer</button>
                </form>
            </div>
        </x-fenetre-modale>
    @endcanany
</article>
