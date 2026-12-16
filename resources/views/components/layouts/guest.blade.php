{{-- Layout des visiteurs (<x-layouts.guest>) : pages de connexion et d'inscription.
     Il affiche les messages flash et les erreurs de validation au-dessus du contenu --}}

<!DOCTYPE html>
<html lang="fr">
<x-partials.head />
<body class="bg-gray-50 text-gray-800">
<x-partials.header />
@env('demo')
    <x-partials.bandeau-demo />
@endenv

<main class="mx-auto max-w-md p-4">
    <x-partials.flash-messages />
    {{-- Fortify range ses confirmations (lien envoyé, mot de passe changé) sous la clé « status » --}}
    @if (session('status'))
        <x-partials.alert type="success" class="mb-4">{{ session('status') }}</x-partials.alert>
    @endif
    @if ($errors->any())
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
