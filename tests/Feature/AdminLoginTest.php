<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_EMAIL = 'admin@example.test';

    private const ADMIN_PASSWORD = 'test-admin-password-123';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('admin.seed_email', self::ADMIN_EMAIL);
        config()->set('admin.seed_password', self::ADMIN_PASSWORD);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_seeded_admin_can_login_and_view_dashboard(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', self::ADMIN_EMAIL)->firstOrFail();

        $this->assertSame('admin', $admin->role);

        $this->post(route('login.post'), [
            'email' => self::ADMIN_EMAIL,
            'password' => self::ADMIN_PASSWORD,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang');
    }

    public function test_seeding_an_existing_admin_does_not_reset_its_password(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', self::ADMIN_EMAIL)->firstOrFail();
        $originalPasswordHash = $admin->password;

        config()->set('admin.seed_password', 'rotated-test-admin-password-456');
        $this->seed(AdminSeeder::class);

        $this->assertSame($originalPasswordHash, $admin->fresh()->password);
    }

    public function test_admin_seeder_does_not_promote_an_existing_user_account(): void
    {
        $user = User::factory()->create([
            'email' => self::ADMIN_EMAIL,
            'role' => 'user',
        ]);

        try {
            $this->seed(AdminSeeder::class);
            $this->fail('The seeder should reject an email already assigned to a regular user.');
        } catch (LogicException $exception) {
            $this->assertSame('ADMIN_SEED_EMAIL is already assigned to a non-admin account.', $exception->getMessage());
        }

        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->from(route('login'))->post(route('login.post'), [
            'email' => self::ADMIN_EMAIL,
            'password' => 'password-salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_access_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_regular_user_login_does_not_return_to_an_admin_intended_url(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'staff-password-123',
            'role' => 'user',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->post(route('login.post'), [
            'email' => 'staff@example.com',
            'password' => 'staff-password-123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_ends_admin_session(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post(route('login.post'), [
            'email' => self::ADMIN_EMAIL,
            'password' => self::ADMIN_PASSWORD,
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
