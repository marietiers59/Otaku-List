{{-- Champ de mot de passe, masqué par défaut, avec un bouton en forme d'œil pour l'afficher ou le masquer --}}
@props(['id'])

<div x-data="{ visible: false }" class="relative">
    <x-input :id="$id" type="password" x-bind:type="visible ? 'text' : 'password'" {{ $attributes->merge(['class' => 'pr-10']) }} />
    <button type="button" @click="visible = ! visible"
            class="absolute bottom-0 right-0 top-1 flex items-center px-3 text-gray-500 hover:text-gray-800"
            x-bind:title="visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
            x-bind:aria-label="visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
            title="Afficher le mot de passe" aria-label="Afficher le mot de passe">
        <i class="fa-solid fa-eye" x-bind:class="{ 'fa-eye': ! visible, 'fa-eye-slash': visible }" aria-hidden="true"></i>
    </button>
</div>
