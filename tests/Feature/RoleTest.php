<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    private function register(string $role)
    {
        return $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => $role,
        ]);
    }

    public function test_someone_can_register_as_an_agency(): void
    {
        $this->register('agency');

        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'role' => 'agency']);
    }

    public function test_agency_link_on_the_homepage_picks_agency_on_the_form(): void
    {
        $this->get('/')->assertSee(route('register', ['role' => 'agency']));

        $this->get('/register?role=agency')->assertSeeInOrder(['value="agency"', 'checked', 'Agency'], false);
        $this->get('/register?role=admin')->assertDontSee('value="admin"', false);
    }

    public function test_nobody_can_register_as_an_admin(): void
    {
        $this->register('admin')->assertSessionHasErrors('role');

        $this->assertDatabaseCount('users', 0);
    }

    // Each row: role, page, expected answer (200 = allowed, 403 = not allowed)
    public static function pages(): array
    {
        return [
            ['traveller', '/dashboard', 200],
            ['traveller', '/agency/treks', 403],
            ['traveller', '/admin/users', 403],
            ['agency', '/dashboard', 200],
            ['agency', '/agency/treks', 200],
            ['agency', '/admin/users', 403],
            ['admin', '/dashboard', 200],
            ['admin', '/agency/treks', 403],
            ['admin', '/admin/users', 200],
        ];
    }

    #[DataProvider('pages')]
    public function test_each_role_only_opens_its_own_pages(string $role, string $page, int $status): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)->get($page)->assertStatus($status);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/agency/treks')->assertRedirect('/login');
    }

    public function test_admin_can_change_another_users_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        $this->actingAs($admin)->patch("/admin/users/{$user->id}", ['role' => 'agency'])->assertRedirect();
        $this->assertSame('agency', $user->fresh()->role);

        $this->patch("/admin/users/{$user->id}", ['role' => 'boss'])->assertSessionHasErrors('role');
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->patch("/admin/users/{$admin->id}", ['role' => 'traveller'])->assertForbidden();
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_users_cannot_give_themselves_a_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch("/admin/users/{$user->id}", ['role' => 'admin'])->assertForbidden();
        $this->patch('/profile', ['name' => 'New Name', 'email' => $user->email, 'role' => 'admin']);

        $this->assertSame('New Name', $user->fresh()->name);
        $this->assertSame('traveller', $user->fresh()->role);
    }

    public function test_make_admin_command(): void
    {
        $user = User::factory()->create();

        $this->artisan('user:make-admin', ['email' => $user->email])->assertSuccessful();
        $this->assertSame('admin', $user->fresh()->role);

        $this->artisan('user:make-admin', ['email' => 'nobody@example.com'])->assertFailed();
    }
}
