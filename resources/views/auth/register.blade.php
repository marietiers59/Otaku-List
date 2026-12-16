{{-- Vue de la page d'inscription : le formulaire est envoyé à la route « register » gérée par Fortify --}}

<x-layouts.guest>
    <h1 class="text-2xl font-bold mb-4">Inscription</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        <div>
            <x-label for="prenom">Prénom</x-label>
            {{-- old('prenom') remet la valeur saisie si la validation échoue (champ vide au premier affichage) --}}
            <x-input id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" required autofocus/>
        </div>

        <div>
            <x-label for="nom">Nom</x-label>
            <x-input id="nom" name="nom" type="text" value="{{ old('nom') }}" required/>
        </div>

        <div>
            <x-label for="email">Adresse e-mail</x-label>
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required/>
        </div>

        <div>
            <x-label for="password">Mot de passe</x-label>
            <x-mot-de-passe id="password" name="password" required/>
        </div>

        <div>
            <x-label for="password_confirmation">Confirmation du mot de passe</x-label>
            <x-mot-de-passe id="password_confirmation" name="password_confirmation" required/>
        </div>

        <button type="submit" class="w-full rounded bg-blue-600 p-2 text-white hover:bg-blue-700">
            Créer mon compte
        </button>

        <p class="text-sm text-center">
            Déjà inscrit ? <a href="{{ route('login') }}" class="text-blue-600 underline">Connectez-vous</a>
        </p>
    </form>
</x-layouts.guest>
