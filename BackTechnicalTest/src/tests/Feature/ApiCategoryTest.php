<?php

namespace Tests\Feature;

use App\Models\Categories;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Passport\Passport;

class ApiCategoryTest extends TestCase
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
     * Test get all categories.
     */
    public function test_can_get_all_categories()
    {
        Categories::factory()->count(5)->create();

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data',
                     'current_page',
                     'per_page',
                     'total',
                 ]);
        $this->assertCount(5, $response->json('data'));
    }

    /**
     * Test creation of category.
     */
    public function test_can_create_category()
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'tech',
            'label' => 'Technology',
            'description' => 'Tech related posts',
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'name' => 'tech',
                 ]);

        $this->assertDatabaseHas('categories', ['name' => 'tech']);
    }

    /**
     * Test get category list for dropdown.
     */
    public function test_can_get_category_list()
    {
        Categories::factory()->create(['label' => 'A', 'status' => 'ENABLED']);
        Categories::factory()->create(['label' => 'B', 'status' => 'ENABLED']);
        Categories::factory()->create(['label' => 'C', 'status' => 'DISABLED']);

        $response = $this->getJson('/api/categories/list');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json());
    }

    /**
     * Test find one category.
     */
    public function test_can_find_one_category()
    {
        $category = Categories::factory()->create();

        $response = $this->getJson("/api/categories/one/{$category->id}");

        $response->assertStatus(200)
                 ->assertJson(['id' => $category->id]);
    }

    /**
     * Test update category.
     */
    public function test_can_update_category()
    {
        $category = Categories::factory()->create(['name' => 'old-name']);

        $response = $this->putJson("/api/categories/{$category->id}", [
            'name' => 'new-name',
            'label' => 'New Label',
            'description' => 'New Description',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'new-name']);
    }

    /**
     * Test update category status.
     */
    public function test_can_update_category_status()
    {
        $category = Categories::factory()->create(['status' => 'ENABLED']);

        $response = $this->putJson("/api/categories/status/{$category->id}", [
            'status' => 'DISABLED',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'status' => 'DISABLED']);
    }

    /**
     * Test delete category.
     */
    public function test_can_delete_category()
    {
        $category = Categories::factory()->create();

        $response = $this->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /**
     * Test 404 on non-existent category.
     */
    public function test_returns_404_on_category_not_found()
    {
        $response = $this->getJson('/api/categories/one/non-existent-uuid');

        $response->assertStatus(404)
                 ->assertJson(['message' => 'Category not found']);
    }
}
