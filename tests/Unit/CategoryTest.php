<?php

namespace Tests\Unit;

/**
 * Ce fichier a été généré avec l'assistance de l'IA (Trae AI).
 * Il couvre les tests unitaires pour le modèle Category.
 */

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test de la création d'une catégorie.
     */
    public function test_category_can_be_created()
    {
        $category = Category::create([
            'name' => 'Concert',
        ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Concert',
        ]);
        
        $this->assertInstanceOf(Category::class, $category);
        $this->assertEquals('Concert', $category->name);
    }

    /**
     * Test de la relation entre catégorie et événements.
     */
    public function test_category_has_many_events()
    {
        // Créer une catégorie
        $category = Category::create(['name' => 'Conférence']);

        // Créer un utilisateur (nécessaire pour créer un événement)
        $user = User::factory()->create();

        // Créer deux événements liés à cette catégorie
        $event1 = Event::create([
            'title' => 'Event 1',
            'description' => 'Desc 1',
            'start_date' => now(),
            'end_date' => now()->addHour(),
            'place' => 'Paris',
            'capacity' => 10,
            'category_id' => $category->id,
            'created_by' => $user->id,
            'status' => 'active'
        ]);

        $event2 = Event::create([
            'title' => 'Event 2',
            'description' => 'Desc 2',
            'start_date' => now(),
            'end_date' => now()->addHour(),
            'place' => 'Lyon',
            'capacity' => 20,
            'category_id' => $category->id,
            'created_by' => $user->id,
            'status' => 'active'
        ]);

        // Vérifier que la catégorie contient bien 2 événements
        $this->assertTrue($category->events->contains($event1));
        $this->assertTrue($category->events->contains($event2));
        $this->assertCount(2, $category->events);
    }
}
