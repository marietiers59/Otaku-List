@props(['episode'])

<a href="{{ route('episodes.show', $episode) }}"
    {{ $attributes->merge(['class' => 'flex items-center gap-3 rounded bg-white p-3 shadow hover:shadow-md']) }}>
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-800">
        {{ $episode->episode_number }}
    </span>
    <span class="min-w-0">
        <span class="block truncate font-medium">{{ $episode->title }}</span>
        <span class="block text-sm text-gray-500">
            {{ $episode->release_date?->format('d/m/Y') ?? 'Date non renseignée' }}
        </span>
    </span>
</a>
