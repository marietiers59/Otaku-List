<?php

namespace Tests\Feature;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Contrôle d'accès aux œuvres (énoncé du jalon 3) :
 * visiteur, utilisateur connecté, contributeur et administrateur.
 */
class OeuvreAccesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Les vues chargent le CSS et le JS avec @vite : inutile de les compiler pour tester
        $this->withoutVite();
    }

    private function membre(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    /** @return array<string, mixed> */
    private function oeuvreValide(): array
    {
        return [
            'titre' => 'Frieren',
            'type' => 'anime',
            'synopsis' => 'Une elfe magicienne voyage après la défaite du roi des démons.',
            'annee' => 2023,
            'status' => 'termine',
            'nb_episodes_tomes' => 28,
            'note' => 4.8,
        ];
    }

    public function test_un_visiteur_voit_la_liste_des_oeuvres(): void
    {
        $this->get(route('oeuvres.index'))->assertOk();
    }

    public function test_un_visiteur_voit_la_fiche_d_une_oeuvre(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->get(route('oeuvres.show', $oeuvre))->assertOk()->assertSee($oeuvre->titre);
    }

    public function test_un_utilisateur_connecte_voit_la_fiche(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($this->membre(User::ROLE_USER))
            ->get(route('oeuvres.show', $oeuvre))
            ->assertOk()
            ->assertSee($oeuvre->titre);
    }

    public function test_un_utilisateur_ne_peut_pas_ouvrir_le_formulaire_de_modification(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($this->membre(User::ROLE_USER))
            ->get(route('oeuvres.edit', $oeuvre))
            ->assertForbidden();
    }

    public function test_un_utilisateur_ne_peut_pas_creer_une_oeuvre(): void
    {
        $this->actingAs($this->membre(User::ROLE_USER))
            ->post(route('oeuvres.store'), $this->oeuvreValide())
            ->assertForbidden();

        $this->assertDatabaseMissing('oeuvres', ['titre' => 'Frieren']);
    }

    public function test_un_contributeur_peut_creer_une_oeuvre(): void
    {
        $this->actingAs($this->membre(User::ROLE_CONTRIBUTEUR))
            ->post(route('oeuvres.store'), $this->oeuvreValide())
            ->assertRedirect(route('oeuvres.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('oeuvres', ['titre' => 'Frieren']);
    }

    public function test_une_oeuvre_incomplete_est_refusee_avec_des_erreurs(): void
    {
        $this->actingAs($this->membre(User::ROLE_CONTRIBUTEUR))
            ->post(route('oeuvres.store'), ['titre' => ''])
            ->assertSessionHasErrors(['titre', 'synopsis', 'annee']);

        $this->assertDatabaseCount('oeuvres', 0);
    }

    public function test_un_contributeur_peut_supprimer_une_oeuvre(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($this->membre(User::ROLE_CONTRIBUTEUR))
            ->delete(route('oeuvres.destroy', $oeuvre))
            ->assertRedirect(route('oeuvres.index'));

        $this->assertModelMissing($oeuvre);
    }

    public function test_seul_un_administrateur_voit_la_liste_des_utilisateurs(): void
    {
        $this->actingAs($this->membre(User::ROLE_CONTRIBUTEUR))
            ->get(route('utilisateurs.index'))
            ->assertForbidden();

        $this->actingAs($this->membre(User::ROLE_ADMINISTRATEUR))
            ->get(route('utilisateurs.index'))
            ->assertOk();
    }
}
