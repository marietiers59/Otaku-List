<?php

namespace Tests\Feature;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Avis sur les œuvres (jalon 5, question 4.1) : dépôt, modification, suppression et droits */
class AvisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Les vues chargent le CSS et le JS avec @vite : inutile de les compiler pour tester
        $this->withoutVite();
    }

    private function membre(string $role = User::ROLE_USER): User
    {
        return User::factory()->create(['role' => $role]);
    }

    /** @return array<string, mixed> */
    private function avisValide(): array
    {
        return ['title' => 'Superbe', 'content' => 'Une histoire prenante du début à la fin.', 'rating' => 4.5];
    }

    public function test_un_visiteur_ne_peut_pas_deposer_d_avis(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->post(route('avis.store', $oeuvre), $this->avisValide())->assertRedirect(route('login'));

        $this->assertDatabaseCount('avis', 0);
    }

    public function test_un_utilisateur_depose_un_avis(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($user)
            ->post(route('avis.store', $oeuvre), $this->avisValide())
            ->assertRedirect(route('oeuvres.show', $oeuvre))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('avis', ['oeuvre_id' => $oeuvre->id, 'user_id' => $user->id, 'title' => 'Superbe', 'rating' => 4.5]);
    }

    public function test_un_deuxieme_avis_sur_la_meme_oeuvre_est_refuse(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $user->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($user)
            ->post(route('avis.store', $oeuvre), $this->avisValide())
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('avis', 1);
    }

    public function test_une_note_en_dehors_de_0_a_5_est_refusee(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($this->membre())
            ->post(route('avis.store', $oeuvre), ['rating' => 6] + $this->avisValide())
            ->assertSessionHasErrors('rating');
    }

    public function test_l_auteur_modifie_son_avis(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $user->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($user)
            ->put(route('avis.update', [$oeuvre, $user]), ['title' => 'Finalement moyen', 'rating' => 3] + $this->avisValide())
            ->assertSessionHas('success');

        $this->assertDatabaseHas('avis', ['oeuvre_id' => $oeuvre->id, 'user_id' => $user->id, 'title' => 'Finalement moyen', 'rating' => 3]);
    }

    public function test_on_ne_peut_ni_modifier_ni_supprimer_l_avis_d_un_autre(): void
    {
        $auteur = $this->membre();
        $autre = $this->membre(User::ROLE_CONTRIBUTEUR);
        $oeuvre = Oeuvre::factory()->create();
        $auteur->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($autre)
            ->put(route('avis.update', [$oeuvre, $auteur]), ['title' => 'Piraté'] + $this->avisValide())
            ->assertForbidden();
        $this->actingAs($autre)
            ->delete(route('avis.destroy', [$oeuvre, $auteur]))
            ->assertForbidden();

        $this->assertDatabaseHas('avis', ['user_id' => $auteur->id, 'title' => 'Superbe']);
    }

    public function test_l_administrateur_supprime_l_avis_d_un_autre(): void
    {
        $auteur = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $auteur->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($this->membre(User::ROLE_ADMINISTRATEUR))
            ->delete(route('avis.destroy', [$oeuvre, $auteur]))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('avis', 0);
    }

    public function test_un_visiteur_voit_les_avis_sur_la_fiche_d_une_oeuvre(): void
    {
        $auteur = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $auteur->avis()->attach($oeuvre, $this->avisValide());

        $this->get(route('oeuvres.show', $oeuvre))
            ->assertOk()
            ->assertSee('Avis (1)')
            ->assertSee('Superbe')
            ->assertSee($auteur->name)
            ->assertSee('Connectez-vous pour donner votre avis')
            ->assertDontSee('Donner mon avis');
    }

    public function test_le_bouton_de_depot_disparait_quand_on_a_deja_donne_son_avis(): void
    {
        $auteur = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $auteur->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($auteur)->get(route('oeuvres.show', $oeuvre))->assertDontSee('Donner mon avis');
        $this->actingAs($this->membre())->get(route('oeuvres.show', $oeuvre))->assertSee('Donner mon avis');
    }

    public function test_le_profil_affiche_ses_avis(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create(['titre' => 'Frieren']);
        $user->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($user)
            ->get(route('profil.show'))
            ->assertOk()
            ->assertSee('Mes avis (1)')
            ->assertSee('Superbe')
            ->assertSee('Frieren');
    }

    public function test_le_profil_propose_de_noter_une_oeuvre_terminee_pas_encore_notee(): void
    {
        $user = $this->membre();
        $user->lectures()->attach(Oeuvre::factory()->create(), ['status' => 'termine']);

        $this->actingAs($user)
            ->get(route('profil.show'))
            ->assertSee('Donner mon avis')
            ->assertSee('Vous avez terminé cette œuvre ?');
    }

    public function test_le_profil_ne_propose_pas_de_noter_une_oeuvre_deja_notee(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $user->lectures()->attach($oeuvre, ['status' => 'termine']);
        $user->avis()->attach($oeuvre, $this->avisValide());

        $this->actingAs($user)->get(route('profil.show'))->assertDontSee('Donner mon avis');
    }
}
