<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Автентифікація та авторизація (розмежування ролей).
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_user_with_role_user_and_hashed_password(): void
    {
        $this->post('/register', [
            'name' => 'Іваненко Петро',
            'email' => 'ivanenko@spec.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin', // спроба підмінити роль має ігноруватися
        ])->assertRedirect(route('cabinet'));

        $user = User::where('email', 'ivanenko@spec.test')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validates_input(): void
    {
        $this->post('/register', ['name' => '', 'email' => 'bad', 'password' => '1', 'password_confirmation' => '2'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('cabinet'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $item = Item::factory()->create();

        $this->get('/cabinet')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));
        $this->post("/items/{$item->id}/applications")->assertRedirect(route('login'));
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_regular_user_cannot_access_admin_area(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/statistics')->assertForbidden();
        $this->actingAs($user)->post('/admin/items', [])->assertForbidden();
        $this->actingAs($user)->delete("/admin/items/{$item->id}")->assertForbidden();
        $this->assertDatabaseHas('items', ['id' => $item->id]);
    }

    public function test_admin_can_open_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Панель керування');
    }
}
