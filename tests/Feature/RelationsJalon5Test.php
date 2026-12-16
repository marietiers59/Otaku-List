<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationsJalon5Test extends TestCase
{
    use RefreshDatabase;

    public function test_une_oeuvre_a_plusieurs_genres_et_un_genre_plusieurs_oeuvres(): void
    {
        $oeuvre = Oeuvre::factory()->create();
        $genres = Genre::factory(2)->create();

        $oeuvre->genres()->attach($genres);

        $this->assertCount(2, $oeuvre->genres);
        $this->assertTrue($genres[0]->oeuvres->contains($oeuvre));
    }

    public function test_un_avis_se_lit_des_deux_cotes(): void
    {
        $user = User::factory()->create();
        $oeuvre = Oeuvre::factory()->create();

        $user->avis()->attach($oeuvre, ['title' => 'Super', 'content' => 'Très bien.', 'rating' => 4.5]);

        $this->assertSame('Super', $oeuvre->avis->first()->avis->title);
        $this->assertEquals(4.5, $user->avis->first()->avis->rating);
    }

    public function test_deux_avis_sur_la_meme_oeuvre_sont_refuses(): void
    {
        $user = User::factory()->create();
        $oeuvre = Oeuvre::factory()->create();
        $donnees = ['title' => 'Avis', 'content' => 'Texte.', 'rating' => 3];

        $user->avis()->attach($oeuvre, $donnees);

        $this->expectException(QueryException::class);
        $user->avis()->attach($oeuvre, $donnees);
    }

    public function test_le_statut_d_une_lecture_se_modifie(): void
    {
        $user = User::factory()->create();
        $oeuvre = Oeuvre::factory()->create();

        $user->lectures()->attach($oeuvre, ['status' => 'en_cours']);
        $user->lectures()->updateExistingPivot($oeuvre->id, ['status' => 'termine']);

        $this->assertSame('termine', $user->fresh()->lectures->first()->lecture->status);
    }

    public function test_supprimer_une_oeuvre_efface_ses_avis_et_ses_lectures(): void
    {
        $user = User::factory()->create();
        $oeuvre = Oeuvre::factory()->create();
        $user->avis()->attach($oeuvre, ['title' => 'A', 'content' => 'B', 'rating' => 2]);
        $user->lectures()->attach($oeuvre);

        $oeuvre->delete();

        $this->assertDatabaseCount('avis', 0);
        $this->assertDatabaseCount('lectures', 0);
    }
}
