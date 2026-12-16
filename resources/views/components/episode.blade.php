@use('App\Models\Oeuvre')
@props(['episode'])

<article {{ $attributes->merge(['class' => 'space-y-2']) }}>
    <h1 class="text-3xl font-bold">Épisode {{ $episode->episode_number }} : {{ $episode->title }}</h1>
    <p>
        <span class="font-medium">Œuvre :</span>
        {{ $episode->oeuvre->titre }} ({{ Oeuvre::TYPES[$episode->oeuvre->type] ?? $episode->oeuvre->type }})
    </p>
    <p><span class="font-medium">Date de sortie :</span> {{ $episode->release_date?->format('d/m/Y') ?? 'non renseignée' }}</p>
    {{-- user_id est mis à null si le compte est supprimé : l'épisode reste, sans auteur --}}
    <p><span class="font-medium">Ajouté par :</span> {{ $episode->user?->name ?? 'compte supprimé' }}</p>
</article>
