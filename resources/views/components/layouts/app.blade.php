{{-- Layout principal (<x-layouts.app>) : gabarit commun aux pages du site ; le contenu de chaque page s'insère à la place de $slot --}}

<!DOCTYPE html>
<html lang="fr">
<x-partials.head />
<body class="bg-gray-50 text-gray-800">
<x-partials.header />
@env('demo')
    <x-partials.bandeau-demo />
@endenv

<main class="p-4">
    {{-- Messages flash : stockés en session pour la requête suivante seulement (par exemple après une redirection) --}}
    <x-partials.flash-messages />
    @if (session('status'))
        <x-partials.alert type="success" class="mb-4">{{ session('status') }}</x-partials.alert>
    @endif
    {{-- @if (Blade) : s'il y a des erreurs de validation, on les affiche dans une alerte --}}
    @if ($errors->any())
        {{-- x-partials.alert permet d’afficher les messages d’erreur de
         validation dans les vues, en utilisant le composant <x-alert>--}}
        <x-partials.alert type="error" title="Le formulaire contient des erreurs." class="mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-partials.alert>
    @endif

    {{ $slot }}
</main>

<x-partials.footer />
</body>
</html>
