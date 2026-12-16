<?php

namespace Tests\Feature;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Lectures en cours (jalon 5, question 3.1) : ajout, modification, suppression et droits */
class LectureTest extends TestCase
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

    public function test_un_visiteur_ne_peut_pas_ajouter_de_lecture(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->post(route('lectures.store'), ['oeuvre_id' => $oeuvre->id, 'status' => 'en_cours'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('lectures', 0);
    }

    public function test_un_utilisateur_ajoute_une_lecture_a_son_nom(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($user)
            ->post(route('lectures.store'), ['oeuvre_id' => $oeuvre->id, 'status' => 'en_cours', 'personal_note' => 'Tome 3'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lectures', [
            'oeuvre_id' => $oeuvre->id, 'user_id' => $user->id, 'status' => 'en_cours', 'personal_note' => 'Tome 3',
        ]);
    }

    public function test_une_oeuvre_deja_dans_ses_lectures_est_refusee(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $user->lectures()->attach($oeuvre, ['status' => 'a_voir']);

        $this->actingAs($user)
            ->post(route('lectures.store'), ['oeuvre_id' => $oeuvre->id, 'status' => 'en_cours'])
            ->assertSessionHasErrors('oeuvre_id');

        $this->assertDatabaseCount('lectures', 1);
    }

    public function test_un_statut_inconnu_est_refuse(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($this->membre())
            ->post(route('lectures.store'), ['oeuvre_id' => $oeuvre->id, 'status' => 'abandonne'])
            ->assertSessionHasErrors('status');
    }

    public function test_un_utilisateur_modifie_sa_lecture(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $user->lectures()->attach($oeuvre, ['status' => 'a_voir']);

        $this->actingAs($user)
            ->put(route('lectures.update', [$oeuvre, $user]), ['status' => 'termine', 'personal_note' => 'Fini en une semaine'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lectures', [
            'oeuvre_id' => $oeuvre->id, 'user_id' => $user->id, 'status' => 'termine', 'personal_note' => 'Fini en une semaine',
        ]);
    }

    public function test_on_ne_peut_ni_modifier_ni_supprimer_la_lecture_d_un_autre(): void
    {
        $proprietaire = $this->membre();
        $autre = $this->membre(User::ROLE_CONTRIBUTEUR);
        $oeuvre = Oeuvre::factory()->create();
        $proprietaire->lectures()->attach($oeuvre, ['status' => 'a_voir']);

        $this->actingAs($autre)
            ->put(route('lectures.update', [$oeuvre, $proprietaire]), ['status' => 'termine'])
            ->assertForbidden();
        $this->actingAs($autre)
            ->delete(route('lectures.destroy', [$oeuvre, $proprietaire]))
            ->assertForbidden();

        $this->assertDatabaseHas('lectures', ['oeuvre_id' => $oeuvre->id, 'user_id' => $proprietaire->id, 'status' => 'a_voir']);
    }

    public function test_l_administrateur_peut_supprimer_la_lecture_d_un_autre(): void
    {
        $proprietaire = $this->membre();
        $oeuvre = Oeuvre::factory()->create();
        $proprietaire->lectures()->attach($oeuvre, ['status' => 'en_cours']);

        $this->actingAs($this->membre(User::ROLE_ADMINISTRATEUR))
            ->delete(route('lectures.destroy', [$oeuvre, $proprietaire]))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('lectures', 0);
    }

    public function test_une_lecture_qui_n_existe_pas_donne_une_erreur_404(): void
    {
        $user = $this->membre();
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs($user)
            ->put(route('lectures.update', [$oeuvre, $user]), ['status' => 'termine'])
            ->assertNotFound();
    }

    public function test_le_profil_affiche_ses_lectures_et_pas_celles_des_autres(): void
    {
        $user = $this->membre();
        $autre = $this->membre();
        $user->lectures()->attach(Oeuvre::factory()->create(), ['status' => 'en_cours', 'personal_note' => 'Arrêtée au tome 5']);
        $autre->lectures()->attach(Oeuvre::factory()->create(), ['status' => 'termine', 'personal_note' => 'Note de quelqu’un d’autre']);

        $this->actingAs($user)
            ->get(route('profil.show'))
            ->assertOk()
            ->assertSee('Mes lectures (1)')
            ->assertSee('Arrêtée au tome 5')
            ->assertSee('En cours')
            ->assertDontSee('Note de quelqu’un d’autre');
    }
}
