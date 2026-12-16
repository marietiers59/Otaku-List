<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Fonctionnalité en plus (jalon 5, question 5.1) : afficher ou masquer le mot de passe avec un œil */
class MotDePasseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Les vues chargent le CSS et le JS avec @vite : inutile de les compiler pour tester
        $this->withoutVite();
    }

    public function test_la_connexion_propose_d_afficher_le_mot_de_passe_masque_par_defaut(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Afficher le mot de passe')
            ->assertSee('type="password"', false);
    }

    public function test_l_inscription_propose_l_oeil_sur_les_deux_mots_de_passe(): void
    {
        $page = $this->get(route('register'))->assertOk()->getContent();

        $this->assertSame(2, substr_count($page, 'aria-label="Afficher le mot de passe"'));
    }

    public function test_la_connexion_fonctionne_toujours(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }
}
