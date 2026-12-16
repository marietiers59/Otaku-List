@php
    // Lien de la page courante mis en valeur
    $lien = fn (string $route) => request()->routeIs($route) ? 'font-semibold text-blue-700' : 'hover:text-blue-700';
@endphp
<header class="p-4 bg-white shadow">
    {{-- Barre de navigation --}}
    <nav class="flex flex-wrap items-center gap-4">
        <a href="{{ route('accueil') }}" class="{{ $lien('accueil') }}"><i class="fa-solid fa-house"></i> Accueil</a>
        <a href="{{ route('oeuvres.index') }}" class="{{ $lien('oeuvres.*') }}"><i class="fa-solid fa-book-open"></i> Oeuvres</a>
        <a href="{{ route('presentation') }}" class="{{ $lien('presentation') }}"><i class="fa-solid fa-circle-info"></i> Présentation</a>
        <a href="{{ route('contact') }}" class="{{ $lien('contact') }}"><i class="fa-solid fa-envelope"></i> Contact</a>

        <div class="ml-auto flex items-center gap-4">
            {{-- @guest : affiché seulement si le visiteur n'est pas connecté --}}
            @guest
                <a href="{{ route('register') }}" class="{{ $lien('register') }}"><i class="fa-solid fa-user-plus"></i> Inscription</a>
                <a href="{{ route('login') }}" class="{{ $lien('login') }}"><i class="fa-solid fa-right-to-bracket"></i> Connexion</a>
            @endguest

            {{-- @auth : affiché seulement si l'utilisateur est connecté --}}
            @auth
                {{-- x-data (Alpine.js) crée l'état du menu déroulant : open: false = menu fermé au départ --}}
                <div class="relative" x-data="{ open: false }">
                    {{-- @click : à chaque clic, open = !open inverse l'état (le menu s'ouvre ou se ferme).
                    Ce sont @guest et @auth, et non ce bouton, qui masquent l'inscription une fois connecté --}}
                    <button type="button" @click="open = !open" class="flex items-center gap-2">
                        {{-- Auth::user()->name affiche le nom de l'utilisateur connecté --}}
                        <i class="fa-solid fa-user"></i> {{ Auth::user()->name }}
                        <i class="fa-solid fa-caret-down"></i>
                    </button>
                    {{-- x-show affiche le menu quand open vaut true ; @click.outside le referme si on clique ailleurs --}}
                    <div x-show="open" @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 rounded border bg-white shadow">
                        <a href="{{ route('profil.show') }}" class="block px-4 py-2 hover:bg-gray-100">
                            <i class="fa-solid fa-id-card"></i> Profil
                        </a>
                        {{-- @can('manage-users') : lien visible seulement si l'utilisateur a cette autorisation (Gate réservé aux admins) --}}
                        @can('manage-users')
                            <a href="{{ route('utilisateurs.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                <i class="fa-solid fa-users"></i> Utilisateurs
                            </a>
                        @endcan
                        {{-- route('logout') génère l'URL de la route nommée « logout » ; la déconnexion se fait en POST, avec @csrf --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2 text-left hover:bg-gray-100">
                                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>
</header>
