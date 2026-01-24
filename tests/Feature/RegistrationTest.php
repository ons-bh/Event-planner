<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    /**
     * Test qu'un utilisateur authentifié peut s'inscrire à un événement.
     */
    public function test_authenticated_user_can_register_for_event()
    {
        // 1. Préparation
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Sport', 'description' => 'Sport events']);

        $event = Event::create([
            'title' => 'Marathon',
            'description' => 'Run 42km',
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonth()->addHours(5),
            'place' => 'City Center',
            'capacity' => 100,
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        // 2. Action : Authentification et requête POST pour s'inscrire
        $response = $this->actingAs($user)
            ->post(route('registrations.store', $event));

        // 3. Vérification
        // Doit rediriger (back) avec un message de succès
        $response->assertStatus(302);
        $response->assertSessionHas('success');

        // Vérifier en base de données
        $this->assertDatabaseHas('registrations', [
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);
    }

    /**
     * Test qu'un utilisateur ne peut pas s'inscrire si l'événement est complet.
     */
    public function test_user_cannot_register_if_event_is_full()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::create(['name' => 'Workshop', 'description' => 'Workshops']);

        // Événement avec capacité 1 (déjà pris par otherUser)
        $event = Event::create([
            'title' => 'VIP Workshop',
            'description' => 'Exclusive',
            'start_date' => now()->addWeek(),
            'end_date' => now()->addWeek()->addHours(2),
            'place' => 'Hotel',
            'capacity' => 1,
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        // Remplir l'événement
        \App\Models\Registration::create(['user_id' => $otherUser->id, 'event_id' => $event->id]);

        // Essayer de s'inscrire
        $response = $this->actingAs($user)
            ->post(route('registrations.store', $event));

        // Vérification
        $response->assertStatus(302);
        $response->assertSessionHas('error', 'Désolé, cet événement est complet.');

        // Vérifier qu'il n'y a pas d'inscription pour cet utilisateur
        $this->assertDatabaseMissing('registrations', [
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);
    }
}
