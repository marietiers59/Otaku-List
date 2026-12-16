@props(['episodes'])

<section {{ $attributes->merge(['class' => 'mt-8']) }}>
    <h2 class="mb-3 text-xl font-semibold">Épisodes ({{ $episodes->count() }})</h2>

    @if ($episodes->isEmpty())
        <x-partials.alert type="info">Aucun épisode pour cette œuvre.</x-partials.alert>
    @else
        <div class="grid gap-3 grid-cols-1 md:grid-cols-3">
            @foreach ($episodes as $episode)
                <x-episode-card :episode="$episode" />
            @endforeach
        </div>
    @endif
</section>
