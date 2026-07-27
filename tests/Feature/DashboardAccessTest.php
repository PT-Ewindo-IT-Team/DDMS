<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Baseline smoke test: each role's own dashboard route renders without
     * error. This is the first automated check on these views — a Blade
     * syntax error introduced while refactoring shared markup/JS would
     * otherwise only surface via manual testing.
     */
    public function test_each_role_can_load_its_own_dashboard(): void
    {
        $routes = [
            'Staff' => '/staff',
            'QMS' => '/qms',
            'PIC' => '/pic',
            'Manager' => '/manager',
        ];

        foreach ($routes as $role => $route) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get($route)
                ->assertStatus(200);
        }
    }
}
