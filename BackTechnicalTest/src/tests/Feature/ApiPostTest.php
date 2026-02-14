<?php

namespace Tests\Feature;

use App\Models\Categories;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Passport\Passport;

class ApiPostTest extends TestCase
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
     * Test get all posts.
     */
    public function test_can_get_all_posts()
    {
        Post::factory()->count(3)->create();

        $response = $this->getJson('/api/post');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data',
                     'current_page',
                     'per_page',
                     'total',
                 ]);
        $this->assertCount(3, $response->json('data'));
    }

    /**
     * Test search posts.
     */
    public function test_can_search_posts()
    {
        Post::factory()->create(['title' => 'Laravel Test']);
        Post::factory()->create(['title' => 'PHP Unit']);

        $response = $this->getJson('/api/post?search=Laravel');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Laravel Test', $response->json('data.0.title'));
    }

    /**
     * Test create post.
     */
    public function test_can_create_post()
    {
        $category = Categories::factory()->create();

        $response = $this->postJson('/api/post', [
            'title' => 'My New Post',
            'content' => 'This is the content of my new post.',
            'category_id' => $category->id,
            'status' => 'PUBLISHED',
        ]);

        $response->assertStatus(200) // Controller returns 200 after findOne
                 ->assertJson([
                     'title' => 'My New Post',
                 ]);

        $this->assertDatabaseHas('posts', ['title' => 'My New Post']);
    }

    /**
     * Test find one post.
     */
    public function test_can_find_one_post()
    {
        $post = Post::factory()->create();

        $response = $this->getJson("/api/post/{$post->id}");

        $response->assertStatus(200)
                 ->assertJson(['id' => $post->id]);
    }

    /**
     * Test update post.
     */
    public function test_can_update_post()
    {
        $post = Post::factory()->create(['title' => 'Initial Title']);

        $response = $this->putJson("/api/post/{$post->id}", [
            'title' => 'Updated Title',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Updated Title']);
    }

    /**
     * Test update post status.
     */
    public function test_can_update_post_status()
    {
        $post = Post::factory()->create(['status' => 'DRAFT']);

        $response = $this->putJson("/api/post/status/{$post->id}", [
            'status' => 'PUBLISHED',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'status' => 'PUBLISHED']);
    }

    /**
     * Test delete post.
     */
    public function test_can_delete_post()
    {
        $post = Post::factory()->create();

        $response = $this->deleteJson("/api/post/{$post->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    /**
     * Test 404 on non-existent post.
     */
    public function test_returns_404_on_post_not_found()
    {
        $response = $this->getJson('/api/post/non-existent-uuid');

        $response->assertStatus(404)
                 ->assertJson(['message' => 'Post not found']);
    }
}
