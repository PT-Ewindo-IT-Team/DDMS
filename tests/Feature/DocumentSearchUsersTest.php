<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentSearchUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_matches_name_regardless_of_case(): void
    {
        $me = User::factory()->create(['name' => 'Requesting User']);
        User::factory()->create(['name' => 'Manager User', 'role' => 'Manager']);

        $response = $this->actingAs($me)->getJson('/users/search?q=manager');

        $response->assertStatus(200);
        $response->assertJsonFragment(['name' => 'Manager User']);
    }

    public function test_search_matches_role_regardless_of_case(): void
    {
        $me = User::factory()->create(['name' => 'Requesting User']);
        User::factory()->create(['name' => 'Someone Else', 'role' => 'Manager']);

        $response = $this->actingAs($me)->getJson('/users/search?q=MANAGER');

        $response->assertStatus(200);
        $response->assertJsonFragment(['name' => 'Someone Else']);
    }
}
