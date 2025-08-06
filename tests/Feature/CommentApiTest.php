<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CommentApiTest extends TestCase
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
     * Test getting all comments.
     */
    public function test_can_get_all_comments(): void
    {
        // Создаем пользователей, посты и комментарии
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

        $post = Post::create([
            'user_id' => $user1->id,
            'body' => 'Post content',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $user1->id,
            'body' => 'First comment',
        ]);
        
        Comment::create([
            'post_id' => $post->id,
            'user_id' => $user2->id,
            'body' => 'Second comment',
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson('/api/comments');

        $response->assertStatus(200)
                ->assertJsonCount(2, 'data');
    }

    /**
     * Test creating a comment.
     */
    public function test_can_create_comment(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Post for comment',
        ]);

        $commentData = [
            'post_id' => $post->id,
            'user_id' => $this->user->id,
            'body' => 'This is a test comment'
        ];

        $response = $this->actingAs($this->user)
                        ->postJson('/api/comments', $commentData);

        $response->assertStatus(201)
                ->assertJsonFragment(['body' => 'This is a test comment']);

        $this->assertDatabaseHas('comments', $commentData);
    }

    /**
     * Test getting a specific comment.
     */
    public function test_can_get_comment(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Post content',
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $this->user->id,
            'body' => 'Test comment content',
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson("/api/comments/{$comment->id}");

        $response->assertStatus(200)
                ->assertJsonFragment(['id' => $comment->id]);
    }

    /**
     * Test updating a comment.
     */
    public function test_can_update_comment(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Post content',
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $this->user->id,
            'body' => 'Original comment content',
        ]);
        
        $updateData = [
            'post_id' => $post->id,
            'user_id' => $this->user->id,
            'body' => 'Updated comment content'
        ];

        $response = $this->actingAs($this->user)
                        ->putJson("/api/comments/{$comment->id}", $updateData);

        $response->assertStatus(200)
                ->assertJsonFragment(['body' => 'Updated comment content']);

        $this->assertDatabaseHas('comments', $updateData);
    }

    /**
     * Test deleting a comment.
     */
    public function test_can_delete_comment(): void
    {
        $post = Post::create([
            'user_id' => $this->user->id,
            'body' => 'Post content',
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $this->user->id,
            'body' => 'Comment to delete',
        ]);

        $response = $this->actingAs($this->user)
                        ->deleteJson("/api/comments/{$comment->id}");

        $response->assertStatus(200)
                ->assertJsonFragment(['message' => 'Comment deleted successfully']);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
} 