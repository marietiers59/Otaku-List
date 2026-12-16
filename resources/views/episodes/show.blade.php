<x-layouts.app>
    <a href="{{ route('oeuvres.show', $episode->oeuvre) }}" class="text-blue-600 underline">
        <i class="fa-solid fa-arrow-left"></i> Retour à « {{ $episode->oeuvre->titre }} »
    </a>

    <div class="mt-4 space-y-2">
        <x-episode :episode="$episode" />

        <div class="flex gap-2">
            @can('update', $episode)
                <a href="{{ route('episodes.edit', $episode) }}" class="inline-block rounded border px-3 py-1 text-sm">
                    <i class="fa-solid fa-pen"></i> Modifier
                </a>
            @endcan
            @can('delete', $episode)
                <x-episode-delete :episode="$episode" />
            @endcan
        </div>
    </div>
</x-layouts.app>
