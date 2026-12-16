@props(['studio' => null])

<div {{ $attributes->merge(['class' => 'rounded bg-white p-4 shadow']) }}>
    <h2 class="mb-2 text-lg font-semibold">Studio</h2>

    @if ($studio)
        <p class="font-medium">{{ $studio->name }}</p>
        <p class="text-sm text-gray-600">
            <i class="fa-solid fa-location-dot"></i> {{ $studio->country }}
            · fondé en {{ $studio->founded_year }}
        </p>
        @isset($studio->oeuvres_count)
            <p class="text-sm text-gray-600">{{ $studio->oeuvres_count }} œuvre(s) au catalogue</p>
        @endisset
    @else
        <p class="text-gray-500">Studio non renseigné</p>
    @endif
</div>
