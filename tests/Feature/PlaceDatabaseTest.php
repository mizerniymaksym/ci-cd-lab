<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaceDatabaseTest extends TestCase
{
    use RefreshDatabase;

    private array $admin = ['X-User-Role' => 'admin'];

    public function test_can_fetch_places_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Культура']);
        $tag = Tag::factory()->create(['name' => 'Wi-Fi', 'slug' => 'wi-fi']);
        $place = Place::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ратуша',
        ]);
        $place->tags()->attach($tag);

        $this->getJson('/api/places')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Ратуша'])
            ->assertJsonFragment(['name' => 'Культура'])
            ->assertJsonFragment(['name' => 'Wi-Fi']);
    }

    public function test_can_create_place_with_category_and_tags_in_database(): void
    {
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $response = $this->withHeaders($this->admin)->postJson('/api/places', [
            'category_id' => $category->id,
            'name' => 'Залізничний вокзал',
            'address' => 'пл. Привокзальна, 1, Івано-Франківськ',
            'latitude' => 48.9147,
            'longitude' => 24.7175,
            'tags' => $tags->pluck('id')->all(),
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('places', [
            'name' => 'Залізничний вокзал',
            'category_id' => $category->id,
        ]);

        $placeId = $response->json('data.id');

        foreach ($tags as $tag) {
            $this->assertDatabaseHas('place_tag', [
                'place_id' => $placeId,
                'tag_id' => $tag->id,
            ]);
        }
    }

    public function test_update_syncs_tags(): void
    {
        $place = Place::factory()->create();
        $oldTags = Tag::factory()->count(2)->create();
        $newTag = Tag::factory()->create();
        $place->tags()->attach($oldTags);

        $this->withHeaders($this->admin)
            ->putJson("/api/places/{$place->id}", ['tags' => [$newTag->id]])
            ->assertOk();

        $this->assertDatabaseCount('place_tag', 1);
        $this->assertDatabaseHas('place_tag', ['place_id' => $place->id, 'tag_id' => $newTag->id]);
    }

    public function test_deleting_place_cascades_to_pivot_table(): void
    {
        $place = Place::factory()->create();
        $place->tags()->attach(Tag::factory()->count(2)->create());

        $this->withHeaders($this->admin)
            ->deleteJson("/api/places/{$place->id}")
            ->assertOk();

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
        $this->assertDatabaseCount('place_tag', 0);
        $this->assertDatabaseCount('tags', 2);
    }

    public function test_store_rejects_unknown_category_and_tags(): void
    {
        $this->withHeaders($this->admin)->postJson('/api/places', [
            'category_id' => 999,
            'name' => 'Привид',
            'address' => 'нізвідки',
            'latitude' => 48.9,
            'longitude' => 24.7,
            'tags' => [999],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id', 'tags.0']);

        $this->assertDatabaseCount('places', 0);
    }
}
