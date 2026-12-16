{{-- Une lecture du profil : l'œuvre, le statut, la note personnelle, les boutons pour la modifier ou la supprimer,
     et « Donner mon avis » tant que l'œuvre n'est pas notée --}}
@props(['oeuvre', 'dejaNotee' => false])
@use('App\Models\Avis')
@use('App\Models\Lecture')

@php($lecture = $oeuvre->lecture)

<div x-data="{ modifier: false, supprimer: false, avis: false }" class="rounded bg-white p-4 shadow">
    <a href="{{ route('oeuvres.show', $oeuvre) }}" class="font-semibold text-blue-700 hover:underline">{{ $oeuvre->titre }}</a>
    <p class="mt-1">
        <span class="rounded bg-gray-100 px-2 py-0.5 text-sm">{{ Lecture::STATUTS[$lecture->status] ?? $lecture->status }}</span>
    </p>
    @if ($lecture->personal_note)
        <p class="mt-2 text-sm text-gray-700">{{ $lecture->personal_note }}</p>
    @endif

    <div class="mt-3 flex flex-wrap gap-2">
        @can('update', $lecture)
            <button type="button" @click="modifier = true" class="rounded border px-3 py-1 text-sm">
                <i class="fa-solid fa-pen"></i> Modifier
            </button>
        @endcan
        @can('delete', $lecture)
            <button type="button" @click="supprimer = true"
                    class="rounded border border-red-600 px-3 py-1 text-sm text-red-600 hover:bg-red-50">
                <i class="fa-solid fa-trash"></i> Supprimer
            </button>
        @endcan
        @if (! $dejaNotee)
            @can('create', Avis::class)
                <button type="button" @click="avis = true"
                        class="rounded border border-blue-600 px-3 py-1 text-sm text-blue-600 hover:bg-blue-50">
                    <i class="fa-solid fa-comment"></i> Donner mon avis
                </button>
            @endcan
        @endif
    </div>

    <x-fenetre-modale ouverte="modifier" :titre="'Modifier « ' . $oeuvre->titre . ' »'">
        <form method="POST" action="{{ route('lectures.update', [$oeuvre, $lecture->user_id]) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <x-lecture-fields :lecture="$lecture" :prefixe="'lecture_' . $oeuvre->id" />
            @if ($lecture->status === 'termine' && ! $dejaNotee)
                <p class="rounded bg-blue-50 p-3 text-sm">
                    Vous avez terminé cette œuvre ?
                    <button type="button" @click="modifier = false; avis = true" class="font-medium text-blue-700 underline">
                        Donner mon avis
                    </button>
                </p>
            @endif
            <div class="flex justify-end gap-2">
                <button type="button" @click="modifier = false" class="rounded border px-4 py-2">Annuler</button>
                <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Enregistrer</button>
            </div>
        </form>
    </x-fenetre-modale>

    <x-fenetre-modale ouverte="supprimer" titre="Supprimer la lecture">
        <p class="mb-4">Retirer « {{ $oeuvre->titre }} » de vos lectures ? Votre note personnelle sera perdue.</p>
        <div class="flex justify-end gap-2">
            <button type="button" @click="supprimer = false" class="rounded border px-4 py-2">Annuler</button>
            <form method="POST" action="{{ route('lectures.destroy', [$oeuvre, $lecture->user_id]) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-700">Supprimer</button>
            </form>
        </div>
    </x-fenetre-modale>

    @if (! $dejaNotee)
        <x-avis-fenetre :oeuvre="$oeuvre" ouverte="avis" />
    @endif
</div>
