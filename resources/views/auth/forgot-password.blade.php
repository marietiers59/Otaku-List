{{-- Vue « Mot de passe oublié » : le formulaire envoie l'adresse à la route password.email de Fortify --}}
{{-- x-layouts.guest est un layout spécifique (différent du layout principal
    <x-layout.app>) pour les pages accessibles aux utilisateurs non connectés --}}
<x-layouts.guest>
    <h1 class="text-2xl font-bold mb-4">Mot de passe oublié</h1>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        <p class="text-sm text-gray-600">
            Indiquez votre adresse e-mail : vous recevrez un lien pour choisir un nouveau mot de passe.
        </p>

        <div>
            {{--Le composant <x-label> est utilisé pour générer les étiquettes des champs de formulaire.--}}
            <x-label for="email">Adresse e-mail</x-label>
            {{--Le composant <x-input> est utilisé pour générer les champs de saisie du formulaire.--}}
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus/>
        </div>

        <button type="submit" class="w-full rounded bg-blue-600 p-2 text-white hover:bg-blue-700">
            Envoyer le lien
        </button>

        <p class="text-sm text-center">
            <a href="{{ route('login') }}" class="text-blue-600 underline">Retour à la connexion</a>
        </p>
    </form>
</x-layouts.guest>
