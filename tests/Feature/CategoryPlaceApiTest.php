<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryPlaceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_place_in_category(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson("/api/v1/categories/{$category->id}/places", [
            'name' => 'Ратуша',
            'address' => 'пл. Ринок, 1, Івано-Франківськ',
            'latitude' => 48.9226,
            'longitude' => 24.7111,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Ратуша');

        $this->assertDatabaseHas('places', [
            'name' => 'Ратуша',
            'category_id' => $category->id,
            'is_verified' => false,
        ]);
    }

    public function test_store_with_invalid_data_does_not_touch_database(): void
    {
        $category = Category::factory()->create();

        $this->postJson("/api/v1/categories/{$category->id}/places", [
            'name' => 'X',
            'latitude' => 200,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'address', 'latitude', 'longitude']);

        $this->assertDatabaseCount('places', 0);
    }

    public function test_scoped_binding_rejects_place_from_another_category(): void
    {
        $category = Category::factory()->create();
        $foreignPlace = Place::factory()->create();

        $this->getJson("/api/v1/categories/{$category->id}/places/{$foreignPlace->id}")
            ->assertNotFound();
    }
}
