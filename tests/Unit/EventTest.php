<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class EventTest extends TestCase
{
    /**
     * Test si l'événement détecte correctement les places disponibles.
     */
    public function test_event_has_available_seats()
    {
        // Créer les dépendances
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Concert', 'description' => 'Musique']);

        // Créer un événement avec une capacité de 5
        $event = Event::create([
            'title' => 'Test Event',
            'description' => 'Description de test',
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(1)->addHours(2),
            'place' => 'Paris',
            'capacity' => 5,
            'price' => 10.00,
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        // Vérifier qu'il y a des places
        $this->assertTrue($event->hasAvailableSeats());
        $this->assertEquals(5, $event->available_seats);

        // Simuler 5 inscriptions
        for ($i = 0; $i < 5; $i++) {
            $u = User::factory()->create();
            Registration::create(['user_id' => $u->id, 'event_id' => $event->id]);
        }

        // Rafraîchir l'instance pour avoir les dernières relations
        $event->refresh();

        // Vérifier qu'il n'y a plus de places
        $this->assertFalse($event->hasAvailableSeats());
        $this->assertEquals(0, $event->available_seats);
    }

    /**
     * Test pour vérifier si un utilisateur est déjà inscrit.
     */
    public function test_check_if_user_is_registered()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Tech', 'description' => 'Tech events']);

        $event = Event::create([
            'title' => 'Tech Talk',
            'description' => 'Talk about Laravel',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(2)->addHours(2),
            'place' => 'Lyon',
            'capacity' => 50,
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        // L'utilisateur n'est pas encore inscrit
        $this->assertFalse($event->isUserRegistered($user->id));

        // Inscription
        Registration::create(['user_id' => $user->id, 'event_id' => $event->id]);

        // L'utilisateur doit être inscrit
        $this->assertTrue($event->isUserRegistered($user->id));
    }

    /** @test */
    public function it_calculates_remaining_seats_correctly()
    {
        $event = Event::factory()->create([
            'capacity' => 100,
        ]);

        // Simuler 30 inscriptions
        $event->registrations()->createMany(
            \App\Models\Registration::factory()->count(30)->make()->toArray()
        );

        $this->assertEquals(70, $event->remainingSeats());
    }
}
