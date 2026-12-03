<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlaceApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_place(): void
    {
        $this->postJson('/api/v1/places', ['name' => 'Test Place'])
            ->assertUnauthorized();

        $this->assertDatabaseCount('places', 0);
    }

    public function test_guest_can_read_places_in_resource_format(): void
    {
        Place::factory()->count(2)->create();

        $this->getJson('/api/v1/places')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'address', 'coordinates' => ['lat', 'lng'], 'owner_id', 'category', 'tags'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_user_cannot_update_another_users_place(): void
    {
        $place = Place::factory()->create(['name' => 'Чуже місце']);

        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/v1/places/{$place->id}", ['name' => 'Зламано'])
            ->assertForbidden();

        $this->assertDatabaseHas('places', ['id' => $place->id, 'name' => 'Чуже місце']);
    }

    public function test_user_cannot_delete_another_users_place(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);

        Sanctum::actingAs($intruder);

        $this->deleteJson("/api/v1/places/{$place->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('places', ['id' => $place->id]);
    }

    public function test_admin_can_delete_any_place(): void
    {
        $place = Place::factory()->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->deleteJson("/api/v1/places/{$place->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('places', ['id' => $place->id]);
    }

    public function test_only_admin_can_create_category(): void
    {
        $payload = ['name' => 'Заправки', 'slug' => 'zapravky'];

        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/v1/categories', $payload)->assertForbidden();

        Sanctum::actingAs(User::factory()->admin()->create());
        $this->postJson('/api/v1/categories', $payload)->assertCreated();

        $this->assertDatabaseHas('categories', ['slug' => 'zapravky']);
    }

    public function test_login_returns_token_that_grants_access(): void
    {
        $user = User::factory()->create();

        $token = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonStructure(['user' => ['id', 'name', 'email', 'is_admin'], 'token', 'token_type'])
            ->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_register_ignores_is_admin_field(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => 'Хитрий водій',
            'email' => 'hacker@routewise.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('user.is_admin', false);

        $this->assertDatabaseHas('users', ['email' => 'hacker@routewise.test', 'is_admin' => false]);
    }
}
