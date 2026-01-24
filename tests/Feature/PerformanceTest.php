<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Mesure simple du temps de réponse de la page /login.
     * Objectif: < 1000 ms en environnement de test.
     */
    public function test_login_page_response_time_is_acceptable()
    {
        $start = microtime(true);
        $response = $this->get('/login');
        $durationMs = (microtime(true) - $start) * 1000;

        $response->assertStatus(200);
        $this->assertLessThan(1000, $durationMs, 'Temps de réponse trop élevé: '.$durationMs.'ms');
    }
}
