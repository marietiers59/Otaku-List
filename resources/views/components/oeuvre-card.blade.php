@use('App\Models\Oeuvre')
@props(['oeuvre'])
<div class="flex flex-col justify-between rounded bg-white p-4 shadow hover:shadow-md">
    <a href="{{ route('oeuvres.show', $oeuvre) }}" class="block">
        <x-oeuvre-image :oeuvre="$oeuvre" class="mb-3" />
        <span @class(['inline-block rounded px-2 py-0.5 text-xs font-semibold',
                      'bg-purple-100 text-purple-800' => $oeuvre->type === 'anime',
                      'bg-amber-100 text-amber-800' => $oeuvre->type === 'manga'])>
            {{ Oeuvre::TYPES[$oeuvre->type] ?? $oeuvre->type }}
        </span>
        <h2 class="font-bold">{{ $oeuvre->titre }} ({{ $oeuvre->annee }})</h2>
        <p class="text-sm">{{ $oeuvre->studio?->name ?? 'Studio non renseigné' }} - {{ Oeuvre::STATUTS[$oeuvre->status] ?? $oeuvre->status }} - {{ $oeuvre->note }}/5</p>
    </a>
    @can('update', $oeuvre)
        <div class="mt-3 flex gap-2">
            <a href="{{ route('oeuvres.edit', $oeuvre) }}" class="rounded border px-3 py-1 text-sm">
                <i class="fa-solid fa-pen"></i> Modifier
            </a>
            <x-oeuvre-delete :oeuvre="$oeuvre" />
        </div>
    @endcan
</div>
