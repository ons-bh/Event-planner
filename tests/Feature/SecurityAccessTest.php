<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Un invité doit être redirigé vers /login pour une route protégée.
     */
    public function test_guest_is_redirected_from_protected_route()
    {
        $response = $this->get(route('registrations.index'));
        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }

    /**
     * Un utilisateur non-admin reçoit 403 sur les routes admin.
     */
    public function test_non_admin_gets_403_on_admin_routes()
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get(route('admin.events.index'));
        $response->assertStatus(403);
    }
}
