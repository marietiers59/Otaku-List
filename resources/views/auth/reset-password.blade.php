{{-- Vue « Nouveau mot de passe » : ouverte depuis le lien reçu par e-mail, elle envoie le jeton,
     l'adresse et le nouveau mot de passe à la route password.update de Fortify --}}
<x-layouts.guest>
    <h1 class="text-2xl font-bold mb-4">Nouveau mot de passe</h1>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        {{-- Champs cachés exigés par Fortify : le jeton du lien et l'adresse e-mail --}}
        <x-input type="hidden" name="token" value="{{ old('token', $request->route('token')) }}"/>
        <x-input type="hidden" name="email" value="{{ old('email', $request->email) }}"/>

        <div>
            <x-label for="password">Nouveau mot de passe</x-label>
            <x-mot-de-passe id="password" name="password" required autofocus/>
        </div>

        <div>
            <x-label for="password_confirmation">Confirmation du mot de passe</x-label>
            <x-mot-de-passe id="password_confirmation" name="password_confirmation" required/>
        </div>

        <button type="submit" class="w-full rounded bg-blue-600 p-2 text-white hover:bg-blue-700">
            Enregistrer le mot de passe
        </button>
    </form>
</x-layouts.guest>
