@use('App\Models\User')
@props(['utilisateur' => null])

<div>
    <x-label for="name" value="Nom" />
    <x-input id="name" name="name" type="text" maxlength="255" :value="old('name', $utilisateur?->name)" required />
</div>

<div>
    <x-label for="email" value="Adresse e-mail" />
    <x-input id="email" name="email" type="email" maxlength="255" :value="old('email', $utilisateur?->email)" required />
</div>

<div>
    <x-label for="role" value="Rôle" />
    <select id="role" name="role" required class="mt-1 w-full rounded border border-gray-300 p-2">
        @foreach (User::LIBELLES_ROLES as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected(old('role', $utilisateur?->role ?? User::ROLE_USER) === $valeur)>{{ $libelle }}</option>
        @endforeach
    </select>
</div>

<div>
    <x-label for="password" :value="$utilisateur ? 'Nouveau mot de passe (vide : inchangé)' : 'Mot de passe'" />
    <x-input id="password" name="password" type="password" autocomplete="new-password" :required="! $utilisateur" />
</div>

<div>
    <x-label for="password_confirmation" value="Confirmation du mot de passe" />
    <x-input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
</div>
