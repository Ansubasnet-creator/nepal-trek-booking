<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\Trek;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TrekTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $changes = []): array
    {
        return $changes + [
            'title' => 'Poon Hill sunrise',
            'region_id' => Region::factory()->create()->id,
            'description' => 'A short walk with a big view.',
            'difficulty' => 'easy',
            'days' => 5,
            'price' => 45000,
        ];
    }

    private function agency(): User
    {
        return User::factory()->create(['role' => 'agency']);
    }

    public function test_visitors_can_look_at_treks(): void
    {
        $trek = Trek::factory()->create(['title' => 'Gokyo Lakes']);

        $this->get('/treks')->assertOk()->assertSee('Gokyo Lakes')->assertSee('Rs 85,000');
        $this->get("/treks/{$trek->id}")->assertOk()->assertSee($trek->agency->name);
        $this->get("/regions/{$trek->region_id}")->assertOk()->assertSee('Gokyo Lakes');
        $this->get('/treks/999')->assertNotFound();
    }

    public function test_treks_can_be_filtered_by_region(): void
    {
        $gokyo = Trek::factory()->create(['title' => 'Gokyo Lakes']);
        Trek::factory()->create(['title' => 'Mardi Himal']);

        $this->get("/treks?region={$gokyo->region_id}")->assertSee('Gokyo Lakes')->assertDontSee('Mardi Himal');
        $this->get('/treks?region=')->assertSee('Gokyo Lakes')->assertSee('Mardi Himal');
        $this->get('/treks?region=999')->assertOk()->assertSee('No treks here yet');
    }

    public function test_agency_can_add_edit_and_delete_its_own_trek(): void
    {
        $agency = $this->agency();
        $form = $this->form();

        $this->actingAs($agency)->get('/agency/treks/create')->assertOk();
        $this->post('/agency/treks', $form)->assertRedirect('/agency/treks');
        $trek = $agency->treks()->firstOrFail();

        $this->get('/agency/treks')->assertOk()->assertSee('Poon Hill sunrise');
        $this->get("/agency/treks/{$trek->id}/edit")->assertOk()->assertSee('45000');
        $this->put("/agency/treks/{$trek->id}", ['price' => 50000] + $form)->assertRedirect('/agency/treks');
        $this->assertSame(50000, $trek->fresh()->price);

        $this->delete("/agency/treks/{$trek->id}")->assertRedirect('/agency/treks');
        $this->assertDatabaseCount('treks', 0);
    }

    public function test_agency_cannot_change_the_trek_of_another_agency(): void
    {
        $trek = Trek::factory()->create(['title' => 'Gokyo Lakes']);

        $this->actingAs($this->agency())->get('/agency/treks')->assertDontSee('Gokyo Lakes');
        $this->get("/agency/treks/{$trek->id}/edit")->assertForbidden();
        $this->put("/agency/treks/{$trek->id}", $this->form())->assertForbidden();
        $this->delete("/agency/treks/{$trek->id}")->assertForbidden();

        $this->assertSame('Gokyo Lakes', $trek->fresh()->title);
    }

    public function test_agency_cannot_add_a_trek_for_someone_else(): void
    {
        $agency = $this->agency();

        $this->actingAs($agency)->post('/agency/treks', $this->form(['user_id' => $this->agency()->id]));

        $this->assertSame($agency->id, Trek::firstOrFail()->user_id);
    }

    public function test_travellers_and_admins_cannot_add_treks(): void
    {
        $this->post('/agency/treks', $this->form())->assertRedirect('/login');

        foreach (['traveller', 'admin'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))->post('/agency/treks', $this->form())->assertForbidden();
        }

        $this->assertDatabaseCount('treks', 0);
    }

    // Each row: the field, and a wrong value for it
    public static function wrongValues(): array
    {
        return [
            ['title', ''],
            ['region_id', 999],
            ['description', ''],
            ['difficulty', 'impossible'],
            ['days', 0],
            ['price', -5],
        ];
    }

    #[DataProvider('wrongValues')]
    public function test_wrong_values_are_refused(string $field, string|int $value): void
    {
        $this->actingAs($this->agency())
            ->post('/agency/treks', $this->form([$field => $value]))
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('treks', 0);
    }

    public function test_region_with_treks_cannot_be_deleted(): void
    {
        $trek = Trek::factory()->create();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->delete("/admin/regions/{$trek->region_id}")
            ->assertSessionHasErrors('region');

        $this->assertModelExists($trek->region);
    }

    public function test_deleting_an_agency_account_deletes_its_treks(): void
    {
        $trek = Trek::factory()->create();

        $trek->agency->delete();

        $this->assertDatabaseCount('treks', 0);
    }
}
