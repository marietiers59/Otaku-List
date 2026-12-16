<?php

namespace Tests\Feature;

use App\Models\Episode;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tableau des droits de l'énoncé du jalon 3, pour les 4 profils :
 * visiteur, utilisateur, contributeur, administrateur (#82, #83).
 */
class DroitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function membre(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    /** @return array<string, mixed> */
    private function donnees(): array
    {
        return [
            'titre' => 'Frieren',
            'type' => 'anime',
            'synopsis' => 'Une elfe magicienne voyage après la défaite du roi des démons.',
            'annee' => 2023,
            'status' => 'termine',
            'note' => 4.8,
        ];
    }

    private function episodeDe(User $auteur): Episode
    {
        return Episode::factory()->create(['user_id' => $auteur->id]);
    }

    // --- Visiteur ---

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $episode = $this->episodeDe($this->membre(User::ROLE_CONTRIBUTEUR));

        $this->get(route('oeuvres.create'))->assertRedirect(route('login'));
        $this->get(route('oeuvres.edit', $oeuvre))->assertRedirect(route('login'));
        $this->get(route('episodes.show', $episode))->assertRedirect(route('login'));
        $this->get(route('utilisateurs.index'))->assertRedirect(route('login'));
    }

    // --- Utilisateur ---

    public function test_un_utilisateur_ne_peut_rien_modifier(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $episode = $this->episodeDe($this->membre(User::ROLE_CONTRIBUTEUR));
        $this->actingAs($this->membre(User::ROLE_USER));

        $this->get(route('oeuvres.create'))->assertForbidden();
        $this->get(route('oeuvres.edit', $oeuvre))->assertForbidden();
        $this->delete(route('oeuvres.destroy', $oeuvre))->assertForbidden();
        $this->get(route('oeuvres.episodes.create', $oeuvre))->assertForbidden();
        $this->get(route('episodes.edit', $episode))->assertForbidden();
        $this->get(route('utilisateurs.index'))->assertForbidden();

        $this->assertModelExists($oeuvre);
    }

    public function test_sans_droit_on_recoit_403_avant_la_validation(): void
    {
        // Les droits sont vérifiés par un middleware, avant OeuvreRequest : pas d'erreurs de validation
        $this->actingAs($this->membre(User::ROLE_USER))
            ->post(route('oeuvres.store'), ['titre' => ''])
            ->assertForbidden();
    }

    // --- Contributeur ---

    public function test_un_contributeur_gere_les_oeuvres_mais_pas_les_comptes(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $this->actingAs($this->membre(User::ROLE_CONTRIBUTEUR));

        $this->get(route('oeuvres.create'))->assertOk();
        $this->get(route('oeuvres.edit', $oeuvre))->assertOk();
        $this->put(route('oeuvres.update', $oeuvre), $this->donnees())->assertRedirect(route('oeuvres.show', $oeuvre));
        $this->delete(route('oeuvres.destroy', $oeuvre))->assertRedirect(route('oeuvres.index'));
        $this->get(route('utilisateurs.index'))->assertForbidden();

        $this->assertModelMissing($oeuvre);
    }

    public function test_un_contributeur_ne_modifie_que_ses_episodes(): void
    {
        $contributeur = $this->membre(User::ROLE_CONTRIBUTEUR);
        $sien = $this->episodeDe($contributeur);
        $autre = $this->episodeDe($this->membre(User::ROLE_CONTRIBUTEUR));
        $this->actingAs($contributeur);

        $this->get(route('episodes.edit', $sien))->assertOk();
        $this->get(route('episodes.edit', $autre))->assertForbidden();
        $this->delete(route('episodes.destroy', $autre))->assertForbidden();

        $this->assertModelExists($autre);
    }

    // --- Administrateur ---

    public function test_l_administrateur_peut_tout_faire(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $episode = $this->episodeDe($this->membre(User::ROLE_CONTRIBUTEUR));
        $this->actingAs($this->membre(User::ROLE_ADMINISTRATEUR));

        $this->get(route('oeuvres.create'))->assertOk();
        $this->get(route('oeuvres.edit', $oeuvre))->assertOk();
        $this->get(route('oeuvres.episodes.create', $oeuvre))->assertOk();
        $this->get(route('episodes.edit', $episode))->assertOk();   // l'épisode d'un autre compte
        $this->get(route('utilisateurs.index'))->assertOk();
        $this->delete(route('oeuvres.destroy', $oeuvre))->assertRedirect(route('oeuvres.index'));

        $this->assertModelMissing($oeuvre);
    }
}
