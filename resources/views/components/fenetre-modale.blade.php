{{-- Fenêtre modale Alpine : s'affiche quand la variable Alpine nommée dans « ouverte » vaut true --}}
@props(['ouverte', 'titre'])

<div x-show="{{ $ouverte }}" x-cloak x-transition.opacity
     @keydown.escape.window="{{ $ouverte }} = false"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div @click.outside="{{ $ouverte }} = false" class="w-full max-w-md rounded bg-white p-6 text-left shadow-lg">
        <h3 class="mb-4 text-lg font-semibold">{{ $titre }}</h3>
        {{ $slot }}
    </div>
</div>
