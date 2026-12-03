<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_create_page(): void
    {
        $this->get('/places/create')->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_edit_another_users_place_via_web(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $place = Place::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)
            ->get("/places/{$place->id}/edit")
            ->assertForbidden();
    }

    public function test_user_sees_edit_button_only_for_own_places(): void
    {
        $user = User::factory()->create();
        $own = Place::factory()->create(['user_id' => $user->id]);
        $foreign = Place::factory()->create();

        $this->actingAs($user)
            ->get('/places')
            ->assertOk()
            ->assertSee(route('places.edit', $own), false)
            ->assertDontSee(route('places.edit', $foreign), false);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('places.index'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_with_wrong_password_returns_error(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_creates_user_and_logs_in(): void
    {
        $this->post('/register', [
            'name' => 'Новий водій',
            'email' => 'new@routewise.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('places.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'new@routewise.test', 'is_admin' => false]);
    }

    public function test_driver_cannot_open_category_create_form(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('categories.create'))
            ->assertForbidden();
    }
}
