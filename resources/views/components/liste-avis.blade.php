{{-- Avis sur la fiche d'une œuvre, visibles par tous ; dépôt réservé aux membres connectés qui n'ont pas encore donné leur avis --}}
@props(['avis', 'oeuvre'])
@use('App\Models\Avis')

<section {{ $attributes->merge(['class' => 'mt-8']) }}>
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-xl font-semibold">Avis ({{ $avis->count() }})</h2>
        @auth
            @if (! $avis->contains('user_id', auth()->id()))
                @can('create', Avis::class)
                    <x-avis-form :oeuvre="$oeuvre" />
                @endcan
            @endif
        @else
            <a href="{{ route('login') }}" class="text-sm text-blue-600 underline">Connectez-vous pour donner votre avis</a>
        @endauth
    </div>

    @if ($avis->isEmpty())
        <x-partials.alert type="info">Aucun avis pour l'instant.</x-partials.alert>
    @else
        <div class="space-y-3">
            @foreach ($avis as $unAvis)
                <x-avis-card :avis="$unAvis" />
            @endforeach
        </div>
    @endif
</section>
