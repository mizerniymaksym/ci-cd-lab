<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaceAccessTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'name' => 'Кавʼярня «Франко»',
            'address' => 'вул. Незалежності, 10, Івано-Франківськ',
            'latitude' => 48.9210,
            'longitude' => 24.7100,
            'category_id' => Category::factory()->create()->id,
        ];
    }

    public function test_request_without_admin_header_is_blocked_by_middleware(): void
    {
        $this->postJson('/api/places', $this->payload())
            ->assertStatus(403)
            ->assertJson(['status' => 'access_denied']);
    }

    public function test_request_with_admin_header_passes_middleware(): void
    {
        $this->withHeaders(['X-User-Role' => 'admin'])
            ->postJson('/api/places', $this->payload())
            ->assertStatus(201)
            ->assertHeader('X-Security-Policy', 'Enforced');
    }

    public function test_delete_without_admin_header_is_blocked(): void
    {
        $place = Place::factory()->create();

        $this->deleteJson("/api/places/{$place->id}")->assertStatus(403);
        $this->assertDatabaseHas('places', ['id' => $place->id]);
    }

    public function test_places_list_returns_ok(): void
    {
        $this->getJson('/api/places')->assertStatus(200);
    }

    public function test_unknown_place_returns_not_found(): void
    {
        $this->getJson('/api/places/999')->assertStatus(404);
    }
}
