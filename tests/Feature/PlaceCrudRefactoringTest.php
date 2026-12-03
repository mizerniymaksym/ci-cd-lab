<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendPlaceCreatedNotificationJob;
use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use App\Models\User;
use App\Services\PlaceService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlaceCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_place_with_tags_and_dispatch_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/places', [
            'name' => 'Ратуша',
            'address' => 'пл. Ринок, 1, Івано-Франківськ',
            'latitude' => 48.9226,
            'longitude' => 24.7111,
            'category_id' => $category->id,
            'tags' => $tags->pluck('id')->all(),
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Ратуша')
            ->assertJsonPath('data.owner_id', $user->id);

        $this->assertDatabaseHas('places', ['name' => 'Ратуша', 'user_id' => $user->id]);
        $this->assertDatabaseCount('place_tag', 2);

        Queue::assertPushed(
            SendPlaceCreatedNotificationJob::class,
            fn (SendPlaceCreatedNotificationJob $job) => $job->place->name === 'Ратуша'
        );
    }

    public function test_web_and_api_controllers_produce_identical_database_state(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $payload = fn (string $name): array => [
            'name' => $name,
            'address' => 'вул. Незалежності, 10, Івано-Франківськ',
            'latitude' => 48.9210,
            'longitude' => 24.7100,
            'category_id' => $category->id,
            'tags' => [$tag->id],
        ];

        $this->actingAs($user)
            ->post('/places', $payload('Місце через Web'))
            ->assertRedirect(route('places.index'));

        Sanctum::actingAs($user);
        $this->postJson('/api/v1/places', $payload('Місце через API'))
            ->assertCreated();

        $this->assertDatabaseCount('places', 2);

        $web = Place::where('name', 'Місце через Web')->firstOrFail();
        $api = Place::where('name', 'Місце через API')->firstOrFail();

        foreach (['user_id', 'category_id', 'latitude', 'longitude', 'is_verified'] as $field) {
            $this->assertEquals($web->{$field}, $api->{$field}, "Поле {$field} відрізняється");
        }
        $this->assertSame($web->tags->pluck('id')->all(), $api->tags->pluck('id')->all());

        Queue::assertPushed(SendPlaceCreatedNotificationJob::class, 2);
    }

    public function test_failed_transaction_leaves_no_partial_data_and_no_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        try {
            app(PlaceService::class)->create([
                'name' => 'Місце-привид',
                'address' => 'нізвідки',
                'latitude' => 48.9,
                'longitude' => 24.7,
                'tags' => [999],
            ], $user);

            $this->fail('Очікувалася помилка порушення зовнішнього ключа');
        } catch (QueryException) {
        }

        $this->assertDatabaseCount('places', 0);
        Queue::assertNothingPushed();
    }

    public function test_unchecking_all_tags_in_web_form_detaches_them(): void
    {
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);
        $place->tags()->attach(Tag::factory()->count(2)->create());

        $this->actingAs($owner)
            ->put(route('places.update', $place), [
                'name' => $place->name,
                'address' => $place->address,
                'latitude' => $place->latitude,
                'longitude' => $place->longitude,
                'tags' => '',
            ])
            ->assertRedirect(route('places.index'));

        $this->assertDatabaseCount('place_tag', 0);
    }

    public function test_partial_api_update_keeps_tags(): void
    {
        $owner = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);
        $place->tags()->attach(Tag::factory()->count(2)->create());

        Sanctum::actingAs($owner);

        $this->putJson("/api/v1/places/{$place->id}", ['name' => 'Нова назва'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Нова назва');

        $this->assertDatabaseCount('place_tag', 2);
    }

    public function test_health_check_is_served_by_invokable_controller(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'OK');
    }
}
