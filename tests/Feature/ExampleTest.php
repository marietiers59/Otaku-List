<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /** La page d'accueil répond (sans compiler le CSS et le JS) */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Le layout charge le CSS et le JS avec @vite : inutile de les compiler pour tester
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
