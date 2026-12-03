<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaceViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_places_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Культура']);
        $tag = Tag::factory()->create(['name' => 'Wi-Fi', 'slug' => 'wi-fi']);
        $place = Place::factory()->create([
            'category_id' => $category->id,
            'name' => 'Унікальне Тестове Місце',
        ]);
        $place->tags()->attach($tag);

        $this->get('/places')
            ->assertOk()
            ->assertSee('Унікальне Тестове Місце')
            ->assertSee('Культура')
            ->assertSee('Wi-Fi')
            ->assertSee('Увійти');
    }

    public function test_create_form_validates_input(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/places/create')
            ->post('/places', [
                'name' => '',
                'latitude' => 'не число',
            ])
            ->assertRedirect('/places/create')
            ->assertSessionHasErrors(['name', 'address', 'latitude', 'longitude']);

        $this->assertDatabaseCount('places', 0);
    }

    public function test_store_creates_place_owned_by_current_user(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $this->actingAs($user)
            ->post('/places', [
                'name' => 'Ратуша',
                'address' => 'пл. Ринок, 1, Івано-Франківськ',
                'latitude' => 48.9226,
                'longitude' => 24.7111,
                'category_id' => $category->id,
                'is_verified' => '1',
                'tags' => $tags->pluck('id')->all(),
            ])
            ->assertRedirect(route('places.index'))
            ->assertSessionHas('success');

        $place = Place::where('name', 'Ратуша')->firstOrFail();

        $this->assertSame($user->id, $place->user_id);
        $this->assertSame($category->id, $place->category_id);
        $this->assertDatabaseCount('place_tag', 2);
    }

    public function test_edit_form_is_prefilled_and_uses_method_spoofing(): void
    {
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id, 'name' => 'Залізничний вокзал']);

        $this->actingAs($owner)
            ->get(route('places.edit', $place))
            ->assertOk()
            ->assertSee('value="Залізничний вокзал"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_update_changes_data_and_syncs_tags(): void
    {
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);
        $oldTags = Tag::factory()->count(2)->create();
        $newTag = Tag::factory()->create();
        $place->tags()->attach($oldTags);

        $this->actingAs($owner)
            ->put(route('places.update', $place), [
                'name' => 'Оновлена назва',
                'address' => $place->address,
                'latitude' => $place->latitude,
                'longitude' => $place->longitude,
                'is_verified' => '0',
                'tags' => [$newTag->id],
            ])
            ->assertRedirect(route('places.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('places', ['id' => $place->id, 'name' => 'Оновлена назва']);
        $this->assertDatabaseCount('place_tag', 1);
    }

    public function test_destroy_deletes_place_and_redirects(): void
    {
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->delete(route('places.destroy', $place))
            ->assertRedirect(route('places.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
    }
}
