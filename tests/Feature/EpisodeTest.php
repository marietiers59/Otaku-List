<?php

namespace Tests\Feature;

use App\Models\Episode;
use App\Models\Oeuvre;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EpisodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Les vues chargent le CSS et le JS avec @vite : inutile de les compiler pour tester
        $this->withoutVite();
    }

    private function contributeur(): User
    {
        return User::factory()->create(['role' => User::ROLE_CONTRIBUTEUR]);
    }

    private function episode(Oeuvre $oeuvre, int $numero, array $attributs = []): Episode
    {
        return Episode::factory()->create([
            'oeuvre_id' => $oeuvre->id,
            'episode_number' => $numero,
            ...$attributs,
        ]);
    }

    /** @return array<string, mixed> */
    private function donnees(int $numero, string $titre = 'Un titre'): array
    {
        return ['episode_number' => $numero, 'title' => $titre, 'release_date' => '2026-11-27'];
    }

    // --- Relations ---

    public function test_les_relations_entre_les_modeles_fonctionnent(): void
    {
        $studio = Studio::factory()->create();
        $auteur = $this->contributeur();
        $oeuvre = Oeuvre::factory()->create(['studio_id' => $studio->id]);
        $episode = $this->episode($oeuvre, 1, ['user_id' => $auteur->id]);

        $this->assertTrue($oeuvre->studio->is($studio));
        $this->assertTrue($studio->oeuvres->first()->is($oeuvre));
        $this->assertTrue($episode->oeuvre->is($oeuvre));
        $this->assertTrue($episode->user->is($auteur));
        $this->assertTrue($auteur->episodes->first()->is($episode));
    }

    public function test_les_episodes_d_une_oeuvre_sont_ranges_par_numero(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $this->episode($oeuvre, 3);
        $this->episode($oeuvre, 1);
        $this->episode($oeuvre, 2);

        $this->assertSame([1, 2, 3], $oeuvre->episodes->pluck('episode_number')->all());
    }

    // --- Affichage ---

    public function test_la_fiche_d_une_oeuvre_affiche_son_studio_et_ses_episodes(): void
    {
        $studio = Studio::factory()->create(['name' => 'Studio Test Alpha']);
        $oeuvre = Oeuvre::factory()->create(['studio_id' => $studio->id]);
        $this->episode($oeuvre, 1, ['title' => 'Premier Contact']);

        $this->actingAs(User::factory()->create())
            ->get(route('oeuvres.show', $oeuvre))
            ->assertOk()
            ->assertSee('Studio Test Alpha')
            ->assertSee('Premier Contact');
    }

    public function test_la_fiche_d_une_oeuvre_sans_studio_ni_episode_s_affiche(): void
    {
        $oeuvre = Oeuvre::factory()->create(['studio_id' => null]);

        $this->actingAs(User::factory()->create())
            ->get(route('oeuvres.show', $oeuvre))
            ->assertOk()
            ->assertSee('Studio non renseigné')
            ->assertSee('Aucun épisode pour cette œuvre.');
    }

    public function test_la_page_d_un_episode_affiche_son_auteur(): void
    {
        $auteur = User::factory()->create(['name' => 'Auteur Test', 'role' => User::ROLE_CONTRIBUTEUR]);
        $episode = $this->episode(Oeuvre::factory()->create(), 4, ['title' => 'Le Retour', 'user_id' => $auteur->id]);

        $this->actingAs(User::factory()->create())
            ->get(route('episodes.show', $episode))
            ->assertOk()
            ->assertSee('Le Retour')
            ->assertSee('Auteur Test');
    }

    // --- Unicité du numéro ---

    public function test_l_index_unique_refuse_un_doublon_meme_sans_passer_par_le_formulaire(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $this->episode($oeuvre, 1);

        $this->expectException(UniqueConstraintViolationException::class);

        $this->episode($oeuvre, 1);
    }

    public function test_deux_oeuvres_peuvent_avoir_chacune_un_episode_1(): void
    {
        $this->episode(Oeuvre::factory()->create(), 1);
        $this->episode(Oeuvre::factory()->create(), 1);

        $this->assertDatabaseCount('episodes', 2);
    }

    public function test_ajouter_un_numero_deja_pris_est_refuse_avec_un_message(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $this->episode($oeuvre, 1);

        $this->actingAs($this->contributeur())
            ->post(route('oeuvres.episodes.store', $oeuvre), $this->donnees(1))
            ->assertSessionHasErrors(['episode_number' => 'Cette œuvre a déjà un épisode portant ce numéro.']);

        $this->assertDatabaseCount('episodes', 1);
    }

    public function test_ajouter_le_meme_numero_dans_une_autre_oeuvre_est_accepte(): void
    {
        $this->episode(Oeuvre::factory()->create(), 1);
        $autre = Oeuvre::factory()->create();

        $this->actingAs($this->contributeur())
            ->post(route('oeuvres.episodes.store', $autre), $this->donnees(1))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseCount('episodes', 2);
    }

    public function test_modifier_un_episode_sans_changer_son_numero_est_accepte(): void
    {
        $auteur = $this->contributeur();
        $episode = $this->episode(Oeuvre::factory()->create(), 1, ['user_id' => $auteur->id]);

        $this->actingAs($auteur)
            ->put(route('episodes.update', $episode), $this->donnees(1, 'Titre corrigé'))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('episodes.show', $episode));

        $this->assertDatabaseHas('episodes', ['id' => $episode->id, 'title' => 'Titre corrigé']);
    }

    public function test_modifier_un_episode_vers_le_numero_d_un_autre_est_refuse(): void
    {
        $auteur = $this->contributeur();
        $oeuvre = Oeuvre::factory()->create();
        $this->episode($oeuvre, 1, ['user_id' => $auteur->id]);
        $deuxieme = $this->episode($oeuvre, 2, ['user_id' => $auteur->id]);

        $this->actingAs($auteur)
            ->put(route('episodes.update', $deuxieme), $this->donnees(1))
            ->assertSessionHasErrors('episode_number');

        $this->assertDatabaseHas('episodes', ['id' => $deuxieme->id, 'episode_number' => 2]);
    }
}
