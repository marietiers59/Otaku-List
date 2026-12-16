<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Gestion des comptes par l'administrateur (jalon 3, question 3.3) */
class UtilisateurTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function administrateur(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMINISTRATEUR]);
    }

    /** @return array<string, string> */
    private function donnees(array $remplacements = []): array
    {
        return array_merge([
            'name' => 'Nouveau Membre',
            'email' => 'nouveau@example.com',
            'role' => User::ROLE_CONTRIBUTEUR,
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ], $remplacements);
    }

    public function test_les_autres_roles_recoivent_403_sur_toute_la_gestion_des_comptes(): void
    {
        $cible = User::factory()->create();

        foreach ([User::ROLE_USER, User::ROLE_CONTRIBUTEUR] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));

            $this->get(route('utilisateurs.index'))->assertForbidden();
            $this->get(route('utilisateurs.create'))->assertForbidden();
            $this->post(route('utilisateurs.store'), $this->donnees())->assertForbidden();
            $this->get(route('utilisateurs.edit', $cible))->assertForbidden();
            $this->put(route('utilisateurs.update', $cible), $this->donnees())->assertForbidden();
            $this->delete(route('utilisateurs.destroy', $cible))->assertForbidden();
        }

        $this->assertModelExists($cible);
        $this->assertDatabaseMissing('users', ['email' => 'nouveau@example.com']);
    }

    public function test_l_administrateur_cree_un_compte_avec_un_role(): void
    {
        $this->actingAs($this->administrateur())
            ->post(route('utilisateurs.store'), $this->donnees())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('utilisateurs.index'));

        $this->assertDatabaseHas('users', ['email' => 'nouveau@example.com', 'role' => User::ROLE_CONTRIBUTEUR]);
    }

    public function test_une_adresse_deja_utilisee_est_refusee(): void
    {
        User::factory()->create(['email' => 'nouveau@example.com']);

        $this->actingAs($this->administrateur())
            ->post(route('utilisateurs.store'), $this->donnees())
            ->assertSessionHasErrors('email');
    }

    public function test_l_administrateur_change_le_role_sans_toucher_au_mot_de_passe(): void
    {
        $cible = User::factory()->create(['email' => 'cible@example.com']);

        $this->actingAs($this->administrateur())
            ->put(route('utilisateurs.update', $cible), [
                'name' => $cible->name,
                'email' => 'cible@example.com',   // son adresse actuelle : pas un doublon
                'role' => User::ROLE_CONTRIBUTEUR,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('utilisateurs.index'));

        $cible->refresh();
        $this->assertSame(User::ROLE_CONTRIBUTEUR, $cible->role);
        $this->assertTrue(Hash::check('password', $cible->password));
    }

    public function test_l_administrateur_ne_peut_pas_changer_son_propre_role(): void
    {
        $admin = $this->administrateur();

        $this->actingAs($admin)
            ->put(route('utilisateurs.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_USER,
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_ADMINISTRATEUR, $admin->fresh()->role);
    }

    public function test_l_administrateur_supprime_un_autre_compte_mais_pas_le_sien(): void
    {
        $admin = $this->administrateur();
        $cible = User::factory()->create();
        $this->actingAs($admin);

        $this->delete(route('utilisateurs.destroy', $cible))->assertRedirect(route('utilisateurs.index'));
        $this->assertModelMissing($cible);

        $this->delete(route('utilisateurs.destroy', $admin))->assertSessionHas('error');
        $this->assertModelExists($admin);
    }
}

