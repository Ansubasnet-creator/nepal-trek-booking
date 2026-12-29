<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_shows_login_and_register_links_to_guests(): void
    {
        $this->get('/')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertDontSee(route('dashboard'));
    }

    public function test_homepage_shows_dashboard_link_to_logged_in_users(): void
    {
        $this->actingAs(User::factory()->make())
            ->get('/')
            ->assertSee(route('dashboard'))
            ->assertDontSee(route('register'));
    }
}
