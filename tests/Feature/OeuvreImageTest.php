<?php

namespace Tests\Feature;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Gestion du média d'une œuvre (#38) : fichier envoyé, remplacé, supprimé. */
class OeuvreImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');   // aucun vrai fichier n'est écrit pendant les tests
    }

    private function contributeur(): User
    {
        return User::factory()->create(['role' => User::ROLE_CONTRIBUTEUR]);
    }

    /** Faux fichier image, sans GD : seuls le nom et le type comptent pour la validation */
    private function fausseImage(string $nom): UploadedFile
    {
        return UploadedFile::fake()->create($nom, 100, 'image/jpeg');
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

    /** Œuvre dont l'image est un fichier présent sur le disque */
    private function oeuvreAvecFichier(): Oeuvre
    {
        Storage::disk('public')->put('medias/ancienne.jpg', 'contenu');

        return Oeuvre::factory()->create(['image' => 'medias/ancienne.jpg']);
    }

    public function test_un_fichier_envoye_est_range_sur_le_disque_public(): void
    {
        $this->actingAs($this->contributeur())
            ->post(route('oeuvres.store'), $this->donnees() + ['image_fichier' => $this->fausseImage('affiche.jpg')])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('oeuvres.index'));

        $oeuvre = Oeuvre::firstWhere('titre', 'Frieren');

        $this->assertStringStartsWith('medias/', $oeuvre->image);
        Storage::disk('public')->assertExists($oeuvre->image);
    }

    public function test_un_fichier_qui_n_est_pas_une_image_est_refuse(): void
    {
        $this->actingAs($this->contributeur())
            ->post(route('oeuvres.store'), $this->donnees() + ['image_fichier' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('image_fichier');

        $this->assertDatabaseCount('oeuvres', 0);
    }

    public function test_un_nouveau_fichier_remplace_l_ancien(): void
    {
        $oeuvre = $this->oeuvreAvecFichier();

        $this->actingAs($this->contributeur())
            ->put(route('oeuvres.update', $oeuvre), $this->donnees() + ['image_fichier' => $this->fausseImage('nouvelle.png')])
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('medias/ancienne.jpg');
        Storage::disk('public')->assertExists($oeuvre->fresh()->image);
    }

    public function test_modifier_sans_toucher_a_l_image_la_conserve(): void
    {
        $oeuvre = $this->oeuvreAvecFichier();

        $this->actingAs($this->contributeur())
            ->put(route('oeuvres.update', $oeuvre), $this->donnees())
            ->assertSessionHasNoErrors();

        $this->assertSame('medias/ancienne.jpg', $oeuvre->fresh()->image);
        Storage::disk('public')->assertExists('medias/ancienne.jpg');
    }

    public function test_la_case_supprimer_efface_le_fichier(): void
    {
        $oeuvre = $this->oeuvreAvecFichier();

        $this->actingAs($this->contributeur())
            ->put(route('oeuvres.update', $oeuvre), $this->donnees() + ['supprimer_image' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertNull($oeuvre->fresh()->image);
        Storage::disk('public')->assertMissing('medias/ancienne.jpg');
    }

    public function test_supprimer_une_oeuvre_efface_son_fichier(): void
    {
        $oeuvre = $this->oeuvreAvecFichier();

        $this->actingAs($this->contributeur())
            ->delete(route('oeuvres.destroy', $oeuvre))
            ->assertRedirect(route('oeuvres.index'));

        Storage::disk('public')->assertMissing('medias/ancienne.jpg');
    }
}
