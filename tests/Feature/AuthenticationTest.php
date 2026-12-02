<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_register_page_is_available(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_register_creates_user_with_hashed_password_and_default_role(): void
    {
        $response = $this->post(route('register.store'), [
            'username' => 'budi',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'budi@example.com')->firstOrFail();

        $this->assertSame('budi', $user->username);
        $this->assertSame(User::ROLE_USER, $user->role); // role tidak bisa di-set user
        $this->assertTrue($user->is_active);             // is_active default true
        $this->assertNotSame('password123', $user->password); // password terenkripsi
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_register_user_cannot_set_admin_role(): void
    {
        $this->post(route('register.store'), [
            'username' => 'mallory',
            'name' => 'Mallory',
            'email' => 'mallory@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $user = User::where('email', 'mallory@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_USER, $user->role);
    }

    public function test_register_requires_password_confirmation_and_unique_fields(): void
    {
        $this->post(route('register.store'), [
            'username' => 'budi',
            'name' => 'Budi',
            'email' => 'not-an-email',
            'password' => 'password123',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_active_user_can_login_with_email(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('secret-password'),
            'is_active' => true,
        ]);

        $this->post(route('login.store'), [
            'login' => 'user@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_active_user_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'username' => 'budi_user',
            'password' => Hash::make('secret-password'),
            'is_active' => true,
        ]);

        $this->post(route('login.store'), [
            'login' => 'budi_user',
            'password' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => Hash::make('secret-password'),
            'is_active' => false,
        ]);

        $this->post(route('login.store'), [
            'login' => 'inactive@example.com',
            'password' => 'secret-password',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post(route('login.store'), [
            'login' => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'email' => 'admin@example.com',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post(route('login.store'), [
            'login' => 'admin@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_login_redirects_to_user_dashboard(): void
    {
        User::factory()->create([
            'role' => User::ROLE_USER,
            'email' => 'user@example.com',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post(route('login.store'), [
            'login' => 'user@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_logout_works(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_cannot_access_protected_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('loans.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_inactive_authenticated_user_is_logged_out(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user);

        // Nonaktifkan user. is_active tidak di-fillable, jadi set atribut langsung.
        // (di produksi, session guard membaca ulang user dari DB tiap request)
        $user->is_active = false;
        $user->save();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
