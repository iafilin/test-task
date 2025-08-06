<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Настраиваем хеширование для тестов
        Hash::setRounds(4);
        
        // Создаем пользователя для аутентификации
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    /**
     * Test getting all posts.
     */
    public function test_can_get_all_posts(): void
    {
        // Создаем пользователей и посты
        $user1 = User::create([
            'name' => 'User 1',
            'email' => 'user1@example.com',
            'password' => Hash::make('password'),
        ]);
        
        $user2 = User::create([
            'name' => 'User 2',
            'email' => 'user2@example.com',
            'password' => Hash::make('password'),
        ]);

        Post::create([
            'user_id' => $user1->id,
            'body' => 'First post content',
        ]);
        
        Post::create([
            'user_id' => $user2->id,
            'body' => 'Second post content',
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson('/api/posts');

        $response->assertStatus(200)
                ->assertJsonCount(2, 'data');
    }

    /**
     * Test creating a post.
     */
    public function test_can_create_post(): void
    {
        $postData = [
            'user_id' => $this->user->id,
            'body' => 'This is a test post content'
        ];

        $response = $this->actingAs($this->user)
                        ->postJson('/api/posts', $postData);

        $response->assertStatus(201)
                ->assertJsonFragment(['body' => 'This is a test post content']);

        $this->assertDatabaseHas('posts', $postData);
    }

    /**
     * Test getting a specific post.
     */
    public function test_can_get_post(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Test post content',
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson("/api/posts/{$post->id}");

        $response->assertStatus(200)
                ->assertJsonFragment(['id' => $post->id]);
    }

    /**
     * Test updating a post.
     */
    public function test_can_update_post(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Original post content',
        ]);
        
        $updateData = [
            'user_id' => $this->user->id,
            'body' => 'Updated post content'
        ];

        $response = $this->actingAs($this->user)
                        ->putJson("/api/posts/{$post->id}", $updateData);

        $response->assertStatus(200)
                ->assertJsonFragment(['body' => 'Updated post content']);

        $this->assertDatabaseHas('posts', $updateData);
    }

    /**
     * Test deleting a post.
     */
    public function test_can_delete_post(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Post to delete',
        ]);

        $response = $this->actingAs($this->user)
                        ->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(200)
                ->assertJsonFragment(['message' => 'Post deleted successfully']);

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    /**
     * Test getting comments for a post.
     */
    public function test_can_get_post_comments(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Post with comments',
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson("/api/posts/{$post->id}/comments");

        $response->assertStatus(200);
    }
} 