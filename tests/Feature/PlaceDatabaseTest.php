<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlaceDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_places_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Культура']);
        $tag = Tag::factory()->create(['name' => 'Wi-Fi', 'slug' => 'wi-fi']);
        $place = Place::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ратуша',
        ]);
        $place->tags()->attach($tag);

        $this->getJson('/api/v1/places')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Ратуша')
            ->assertJsonPath('data.0.category.name', 'Культура')
            ->assertJsonPath('data.0.tags.0.name', 'Wi-Fi');
    }

    public function test_can_create_place_with_category_and_tags_in_database(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/places', [
            'category_id' => $category->id,
            'name' => 'Залізничний вокзал',
            'address' => 'пл. Привокзальна, 1, Івано-Франківськ',
            'latitude' => 48.9147,
            'longitude' => 24.7175,
            'tags' => $tags->pluck('id')->all(),
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.owner_id', $user->id);

        $this->assertDatabaseHas('places', [
            'name' => 'Залізничний вокзал',
            'category_id' => $category->id,
            'user_id' => $user->id,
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
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);
        $oldTags = Tag::factory()->count(2)->create();
        $newTag = Tag::factory()->create();
        $place->tags()->attach($oldTags);

        Sanctum::actingAs($owner);

        $this->putJson("/api/v1/places/{$place->id}", ['tags' => [$newTag->id]])
            ->assertOk();

        $this->assertDatabaseCount('place_tag', 1);
        $this->assertDatabaseHas('place_tag', ['place_id' => $place->id, 'tag_id' => $newTag->id]);
    }

    public function test_deleting_place_cascades_to_pivot_table(): void
    {
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);
        $place->tags()->attach(Tag::factory()->count(2)->create());

        Sanctum::actingAs($owner);

        $this->deleteJson("/api/v1/places/{$place->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
        $this->assertDatabaseCount('place_tag', 0);
        $this->assertDatabaseCount('tags', 2);
    }

    public function test_store_rejects_unknown_category_and_tags(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/places', [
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
