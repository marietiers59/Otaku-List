{{-- Affiché seulement sur la démo en ligne (APP_ENV=demo) : données fictives et comptes de test --}}
<aside aria-label="À propos de cette démo" class="border-b border-blue-200 bg-blue-50 px-4 py-3 text-center text-sm text-gray-800">
    <p class="mx-auto max-w-4xl">
        <strong>Démo en ligne.</strong> Les comptes, lectures et avis sont fictifs, et tout se remet à neuf automatiquement.
        @guest
            Pour essayer : <strong>test@example.com</strong> (utilisateur) ou <strong>contributeur@example.com</strong> (contributeur), mot de passe <strong>password</strong>.
        @endguest
        Merci de ne saisir aucune donnée personnelle réelle.
    </p>
</aside>
