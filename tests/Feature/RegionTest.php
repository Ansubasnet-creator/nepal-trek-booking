<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\User;
use Database\Seeders\RegionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegionTest extends TestCase
{
    use RefreshDatabase;

    private array $form = [
        'name' => 'Manaslu',
        'description' => 'A long circuit around the eighth highest mountain.',
        'main_stop' => 'Larkya La',
        'altitude' => 5106,
        'min_days' => 14,
        'max_days' => 18,
    ];

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_visitors_see_regions_from_the_database(): void
    {
        $this->seed(RegionSeeder::class);
        $everest = Region::where('name', 'Everest')->first();

        $this->get('/')->assertOk()->assertSee('Everest')->assertSee('Base camp 5,364 m · 11 to 14 days');
        $this->get('/regions')->assertOk()->assertSee('Langtang');
        $this->get("/regions/{$everest->id}")->assertOk()->assertSee('5,364 m');
        $this->get('/regions/999')->assertNotFound();
    }

    public function test_pages_work_without_any_regions(): void
    {
        $this->get('/')->assertOk()->assertSee('Regions are coming soon');
        $this->get('/regions')->assertOk()->assertSee('No regions have been added yet');
    }

    public function test_homepage_shows_only_three_regions(): void
    {
        Region::factory(4)->create();

        $this->assertCount(3, $this->get('/')->viewData('regions'));
    }

    public function test_seeder_can_run_twice(): void
    {
        $this->seed(RegionSeeder::class);
        $this->seed(RegionSeeder::class);

        $this->assertDatabaseCount('regions', 3);
    }

    public function test_admin_can_add_edit_and_delete_a_region(): void
    {
        $this->actingAs($this->admin())->get('/admin/regions/create')->assertOk();
        $this->post('/admin/regions', $this->form)->assertRedirect('/admin/regions');
        $region = Region::where('name', 'Manaslu')->firstOrFail();

        $this->get('/admin/regions')->assertOk()->assertSee('Manaslu');
        $this->get("/admin/regions/{$region->id}/edit")->assertOk()->assertSee('Larkya La');
        $this->put("/admin/regions/{$region->id}", ['altitude' => 5100] + $this->form)->assertRedirect('/admin/regions');
        $this->assertSame(5100, $region->fresh()->altitude);

        $this->delete("/admin/regions/{$region->id}")->assertRedirect('/admin/regions');
        $this->assertDatabaseCount('regions', 0);
    }

    // Each row: the field, and a wrong value for it
    public static function wrongValues(): array
    {
        return [
            ['name', ''],
            ['name', 'Everest'],
            ['description', str_repeat('a', 301)],
            ['altitude', 9000],
            ['min_days', 0],
            ['max_days', 13],
        ];
    }

    #[DataProvider('wrongValues')]
    public function test_wrong_values_are_refused(string $field, string|int $value): void
    {
        Region::factory()->create(['name' => 'Everest']);

        $this->actingAs($this->admin())
            ->post('/admin/regions', [$field => $value] + $this->form)
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('regions', 1);
    }

    public function test_only_admins_can_change_regions(): void
    {
        $region = Region::factory()->create();

        $this->get('/admin/regions')->assertRedirect('/login');

        foreach (['traveller', 'agency'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get('/admin/regions')->assertForbidden();
            $this->post('/admin/regions', $this->form)->assertForbidden();
            $this->put("/admin/regions/{$region->id}", $this->form)->assertForbidden();
            $this->delete("/admin/regions/{$region->id}")->assertForbidden();
        }

        $this->assertSame($region->name, $region->fresh()->name);
        $this->assertDatabaseCount('regions', 1);
    }
}
