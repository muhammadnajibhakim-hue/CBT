<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_registration_page(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar Akun Baru');
    }

    public function test_registration_creates_a_standard_user_and_redirects_to_login_with_success_notice(): void
    {
        $this->post(route('register.post'), [
            'name' => 'Budi Santoso',
            'email' => 'Budi@example.com',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
            'role' => 'admin',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Pendaftaran akun berhasil. Silakan masuk dengan email dan password Anda.');

        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'user',
        ]);
        $this->assertGuest();

        $user = User::where('email', 'budi@example.com')->firstOrFail();

        $this->assertNotSame('password-aman', $user->password);
        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Pendaftaran akun berhasil. Silakan masuk dengan email dan password Anda.');
        $this->get(route('home'))->assertRedirect(route('login'));
        $this->post(route('login.post'), [
            'email' => 'budi@example.com',
            'password' => 'password-aman',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_missing_required_fields(): void
    {
        $this->from(route('register'))
            ->post(route('register.post'), [])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_password(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->from(route('register'))
            ->post(route('register.post'), [
                'name' => 'Budi Santoso',
                'email' => 'EXISTING@example.com',
                'password' => 'password-aman',
                'password_confirmation' => 'password-berbeda',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.',
            ])
            ->assertSessionHasErrors(['password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_registered_user_can_log_in_and_return_to_requested_public_page(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@example.com',
            'password' => 'password-aman',
        ]);

        $this->get(route('articles'))
            ->assertRedirect(route('login'));

        $this->post(route('login.post'), [
            'email' => 'budi@example.com',
            'password' => 'password-aman',
        ])->assertRedirect(route('articles'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('articles'))->assertOk();
    }
}
