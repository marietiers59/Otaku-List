{{-- Vue de la page de connexion : le formulaire est envoyé à la route « login » gérée par Fortify --}}

{{-- <x-layouts.guest> est un composant Blade : le layout des visiteurs (components/layouts/guest.blade.php) --}}
<x-layouts.guest>
    <h1 class="text-2xl font-bold mb-4">Connexion</h1>

{{-- Tailwind CSS : chaque classe utilitaire applique un style précis (space-y-4, p-6, rounded...) --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-4 bg-white p-6 rounded shadow">
        {{-- @csrf ajoute au formulaire un jeton caché ; sans lui, Laravel rejette la requête (erreur 419).
             C'est la protection contre les attaques CSRF (cross-site request forgery) --}}
        @csrf

        <div>
            <x-label for="email">Adresse e-mail</x-label>
            {{-- autofocus place le curseur dans le champ e-mail dès l'ouverture de la page ;
             old('email') remet l'adresse saisie si la connexion échoue --}}
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus/>
        </div>

        <div>
            <x-label for="password">Mot de passe</x-label>
            <x-mot-de-passe id="password" name="password" required/>
        </div>

        <x-label class="flex items-center gap-2 text-sm">
            <x-input type="checkbox" name="remember"/> Rester connecté
        </x-label>

        <p class="text-sm text-right">
            <a href="{{ route('password.request') }}" class="text-blue-600 underline">Mot de passe oublié ?</a>
        </p>

        <button type="submit" class="w-full rounded bg-blue-600 p-2 text-white hover:bg-blue-700">
            Se connecter
        </button>

        <p class="text-sm text-center">
            Pas encore inscrit ? <a href="{{ route('register') }}" class="text-blue-600 underline">Inscrivez-vous</a>
        </p>
    </form>
</x-layouts.guest>
