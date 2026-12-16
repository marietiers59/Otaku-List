@use('App\Models\User')
<x-layouts.app>
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Utilisateurs</h1>
        <a href="{{ route('utilisateurs.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            <i class="fa-solid fa-plus"></i> Ajouter un compte
        </a>
    </div>

    <table class="w-full max-w-3xl rounded bg-white shadow">
        <thead class="border-b text-left">
        <tr><th class="p-3">Nom</th><th class="p-3">E-mail</th><th class="p-3">Rôle</th><th class="p-3"></th></tr>
        </thead>
        <tbody>
        @foreach ($users as $user)
            <tr class="border-b last:border-0">
                <td class="p-3">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3">{{ User::LIBELLES_ROLES[$user->role] ?? $user->role }}</td>
                <td class="p-3">
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('utilisateurs.edit', $user) }}" class="rounded border px-3 py-1 text-sm">
                            <i class="fa-solid fa-pen"></i> Modifier
                        </a>
                        @unless ($user->is(auth()->user()))
                            <x-utilisateur-delete :utilisateur="$user" />
                        @endunless
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</x-layouts.app>
