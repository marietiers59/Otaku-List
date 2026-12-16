<x-layouts.app>
    <h1 class="text-2xl font-bold mb-4">Modifier mon profil</h1>

    <form method="POST" action="{{ route('profil.update') }}" class="max-w-md space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @method('PUT')

        <div>
            <label for="prenom" class="block text-sm font-medium">Prénom</label>
            <input id="prenom" name="prenom" type="text" value="{{ old('prenom', Str::before($user->name, ' ')) }}" required
                   class="mt-1 w-full rounded border border-gray-300 p-2">
            @error('prenom', 'updateProfileInformation') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="nom" class="block text-sm font-medium">Nom</label>
            <input id="nom" name="nom" type="text" value="{{ old('nom', Str::after($user->name, ' ')) }}" required
                   class="mt-1 w-full rounded border border-gray-300 p-2">
            @error('nom', 'updateProfileInformation') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                   class="mt-1 w-full rounded border border-gray-300 p-2">
            @error('email', 'updateProfileInformation') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('profil.show') }}" class="rounded border px-4 py-2">Annuler</a>
        </div>
    </form>

    <h2 class="mt-8 mb-4 text-xl font-bold">Changer mon mot de passe</h2>

    @if (session('status') === 'password-updated')
        <p class="mb-4 max-w-md rounded bg-green-100 p-3 text-green-800">Votre mot de passe a été modifié.</p>
    @endif

    <form method="POST" action="{{ route('user-password.update') }}" class="max-w-md space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="block text-sm font-medium">Mot de passe actuel</label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                   class="mt-1 w-full rounded border border-gray-300 p-2">
            @error('current_password', 'updatePassword') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium">Nouveau mot de passe</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   class="mt-1 w-full rounded border border-gray-300 p-2">
            @error('password', 'updatePassword') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium">Confirmation du nouveau mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="mt-1 w-full rounded border border-gray-300 p-2">
        </div>

        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Changer le mot de passe</button>
    </form>
</x-layouts.app>
