{{-- « Mes lectures » dans le profil : les cartes et la fenêtre d'ajout (jalon 5, question 3.1) --}}
@props(['lectures', 'oeuvres', 'oeuvresNotees' => collect()])
@use('App\Models\Lecture')

<section x-data="{ ajout: false }" {{ $attributes->merge(['class' => 'mt-8']) }}>
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-xl font-semibold">Mes lectures ({{ $lectures->count() }})</h2>
        @can('create', Lecture::class)
            <button type="button" @click="ajout = true"
                    class="rounded bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700">
                <i class="fa-solid fa-plus"></i> Ajouter une lecture
            </button>
        @endcan
    </div>

    @if ($lectures->isEmpty())
        <x-partials.alert type="info">Aucune lecture pour l'instant : ajoutez une œuvre que vous lisez ou que vous voulez voir.</x-partials.alert>
    @else
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
            @foreach ($lectures as $oeuvre)
                <x-lecture-card :oeuvre="$oeuvre" :deja-notee="$oeuvresNotees->contains($oeuvre->id)" />
            @endforeach
        </div>
    @endif

    <x-fenetre-modale ouverte="ajout" titre="Ajouter une lecture">
        <form method="POST" action="{{ route('lectures.store') }}" class="space-y-4">
            @csrf
            <div>
                <x-label for="nouvelle_lecture_oeuvre" value="Œuvre" />
                <select id="nouvelle_lecture_oeuvre" name="oeuvre_id" required class="mt-1 w-full rounded border border-gray-300 p-2">
                    <option value="">Choisir une œuvre</option>
                    @foreach ($oeuvres as $oeuvre)
                        <option value="{{ $oeuvre->id }}" @selected(old('oeuvre_id') == $oeuvre->id)>{{ $oeuvre->titre }}</option>
                    @endforeach
                </select>
            </div>
            <x-lecture-fields prefixe="nouvelle_lecture" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="ajout = false" class="rounded border px-4 py-2">Annuler</button>
                <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Ajouter</button>
            </div>
        </form>
    </x-fenetre-modale>
</section>
