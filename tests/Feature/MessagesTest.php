<?php

namespace Tests\Feature;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Messages de succès et d'erreur demandés au retour du jalon 2 (#62, #63) */
class MessagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_la_connexion_souhaite_la_bienvenue_avec_le_prenom(): void
    {
        $user = User::factory()->create(['name' => 'Marie Tiers']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Bienvenue, Marie !');
    }

    public function test_la_deconnexion_le_confirme(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Vous êtes déconnecté.');

        $this->assertGuest();
    }

    public function test_l_inscription_le_confirme(): void
    {
        $this->post('/register', [
            'prenom' => 'Aurora',
            'nom' => 'Thellier',
            'email' => 'aurora@example.com',
            'password' => 'MotDePasse-2026',
            'password_confirmation' => 'MotDePasse-2026',
        ])->assertRedirect()->assertSessionHas('success', 'Votre compte a été créé. Bienvenue, Aurora !');

        $this->assertAuthenticated();
    }

    public function test_une_action_refusee_affiche_un_message_d_erreur(): void
    {
        $oeuvre = Oeuvre::factory()->create();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_USER]))
            ->get(route('oeuvres.edit', $oeuvre))
            ->assertForbidden()
            ->assertSee("Vous n'avez pas les droits pour cette action.", false)
            ->assertSee('Revenir à la page précédente');
    }
}
