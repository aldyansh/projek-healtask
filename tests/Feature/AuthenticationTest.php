<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Redirect visitors to sign in before showing personal pages.
     */
    public function test_guest_is_redirected_to_login_from_dashboard_pages(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    /**
     * Authenticate a database-backed user with the Breeze login flow.
     */
    public function test_user_can_log_in_with_credentials_from_pengguna(): void
    {
        $user = User::factory()->create([
            'nama' => 'Alya',
            'email' => 'alya@example.com',
        ]);

        $this->post(route('login'), [
            'email' => 'alya@example.com',
            'password' => 'password',
        ])->assertRedirect(route('beranda'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSeeText('Halo, Alya!');
    }

    /**
     * Reject invalid credentials without authenticating the visitor.
     */
    public function test_login_rejects_an_incorrect_password(): void
    {
        User::factory()->create(['email' => 'alya@example.com']);

        $this->post(route('login'), [
            'email' => 'alya@example.com',
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * Persist newly registered accounts in the project's pengguna table.
     */
    public function test_registration_creates_and_authenticates_a_user(): void
    {
        $this->post(route('register'), [
            'nama' => 'Alya Putri',
            'email' => 'alya@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('beranda'));

        $this->assertDatabaseHas('pengguna', [
            'nama' => 'Alya Putri',
            'email' => 'alya@example.com',
        ]);
        $this->assertAuthenticated();
    }

    /**
     * Reject duplicate email addresses against the custom user table.
     */
    public function test_registration_rejects_an_existing_email(): void
    {
        User::factory()->create(['email' => 'alya@example.com']);

        $this->post(route('register'), [
            'nama' => 'Alya Putri',
            'email' => 'alya@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('pengguna', 1);
        $this->assertGuest();
    }

    /**
     * Invalidate authentication when the user signs out.
     */
    public function test_authenticated_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
