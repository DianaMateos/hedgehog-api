<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\Hedgehog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HedgehogApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_an_authenticated_user_can_list_hedgehogs()
    {
        $role = Role::create(['name' => 'admin']);
        $user = User::factory()->create(['role_id' => $role->id]);

        Hedgehog::create([
            'name' => 'Spike',
            'age' => 6,
            'user_id' => $user->id
        ]);

        $response = $this->actingAs($user, 'sanctum')
                         ->getJson('/api/hedgehogs');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'name', 'age_months', 'owner']
                     ]
                 ]);
    }

    /** @test */
    public function test_an_unauthenticated_user_cannot_access_hedgehogs()
    {
        $response = $this->getJson('/api/hedgehogs');

        $response->assertStatus(401);
    }
}