<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Passport\Passport;

class ApiUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('passport:install --uuids --no-interaction');
        $user = User::factory()->create();
        Passport::actingAs($user);
    }

    /**
     * Test get all users.
     */
    public function test_can_get_all_users()
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/user');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data',
                     'current_page',
                     'per_page',
                     'total',
                 ]);
        // +1 for the authenticated user created in setUp
        $this->assertCount(4, $response->json('data'));
    }

    /**
     * Test create user.
     */
    public function test_can_create_user()
    {
        $response = $this->postJson('/api/user', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200); // UserLogic returns response()->json($user) which is 200
        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
    }

    /**
     * Test find one user.
     */
    public function test_can_find_one_user()
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/user/{$user->id}");

        $response->assertStatus(200)
                 ->assertJson(['id' => $user->id]);
    }

    /**
     * Test update user.
     */
    public function test_can_update_user()
    {
        $user = User::factory()->create(['name' => 'Old Name']);

        $response = $this->putJson("/api/user/{$user->id}", [
            'name' => 'New Name',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'New Name']);
    }

    /**
     * Test delete user.
     */
    public function test_can_delete_user()
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/user/{$user->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Test 404 on non-existent user.
     */
    public function test_returns_404_on_user_not_found()
    {
        $response = $this->getJson('/api/user/non-existent-uuid');

        $response->assertStatus(404)
                 ->assertJson(['message' => 'User not found']);
    }
}
