<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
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
            ->assertSee('Додати місце');
    }

    public function test_create_form_validates_input(): void
    {
        $this->from('/places/create')
            ->post('/places', [
                'name' => '',
                'latitude' => 'не число',
            ])
            ->assertRedirect('/places/create')
            ->assertSessionHasErrors(['name', 'address', 'latitude', 'longitude']);

        $this->assertDatabaseCount('places', 0);
    }

    public function test_store_creates_place_with_tags_and_redirects_with_flash(): void
    {
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $this->post('/places', [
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

        $this->assertSame($category->id, $place->category_id);
        $this->assertTrue($place->is_verified);
        $this->assertDatabaseCount('place_tag', 2);
    }

    public function test_edit_form_is_prefilled_and_uses_method_spoofing(): void
    {
        $place = Place::factory()->create(['name' => 'Залізничний вокзал']);

        $this->get(route('places.edit', $place))
            ->assertOk()
            ->assertSee('value="Залізничний вокзал"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_update_changes_data_and_syncs_tags(): void
    {
        $place = Place::factory()->create();
        $oldTags = Tag::factory()->count(2)->create();
        $newTag = Tag::factory()->create();
        $place->tags()->attach($oldTags);

        $this->put(route('places.update', $place), [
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
        $this->assertDatabaseHas('place_tag', ['place_id' => $place->id, 'tag_id' => $newTag->id]);
    }

    public function test_destroy_deletes_place_and_redirects(): void
    {
        $place = Place::factory()->create();

        $this->delete(route('places.destroy', $place))
            ->assertRedirect(route('places.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
    }
}
