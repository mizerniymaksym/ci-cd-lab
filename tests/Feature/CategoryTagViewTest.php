<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTagViewTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_category_page_lists_only_its_places(): void
    {
        $category = Category::factory()->create();
        Place::factory()->create(['category_id' => $category->id, 'name' => 'Своє місце']);
        Place::factory()->create(['name' => 'Чуже місце']);

        $this->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('Своє місце')
            ->assertDontSee('Чуже місце');
    }

    public function test_slug_is_generated_from_name_when_empty(): void
    {
        $this->actingAs($this->admin())
            ->post(route('categories.store'), [
                'name' => 'Gas Stations',
                'slug' => '',
                'is_active' => '1',
            ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Gas Stations', 'slug' => 'gas-stations']);
    }

    public function test_category_can_be_updated_with_its_own_slug(): void
    {
        $category = Category::factory()->create(['slug' => 'zapravky']);

        $this->actingAs($this->admin())
            ->put(route('categories.update', $category), [
                'name' => 'Заправки АЗС',
                'slug' => 'zapravky',
                'is_active' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Заправки АЗС']);
    }

    public function test_duplicate_tag_name_is_rejected(): void
    {
        Tag::factory()->create(['name' => 'Wi-Fi', 'slug' => 'wi-fi']);

        $this->actingAs($this->admin())
            ->post(route('tags.store'), ['name' => 'Wi-Fi'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('tags', 1);
    }

    public function test_driver_cannot_delete_category(): void
    {
        $category = Category::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('categories.destroy', $category))
            ->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
