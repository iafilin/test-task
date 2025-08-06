<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Настраиваем хеширование для тестов
        Hash::setRounds(4);
        
        // Создаем пользователя для аутентификации
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    /**
     * Test getting all users.
     */
    public function test_can_get_all_users(): void
    {
        // Создаем пользователей напрямую
        User::create([
            'name' => 'User 1',
            'email' => 'user1@example.com',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name' => 'User 2',
            'email' => 'user2@example.com',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name' => 'User 3',
            'email' => 'user3@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson('/api/users');

        $response->assertStatus(200)
                ->assertJsonCount(4, 'data'); // 3 + 1 из setUp
    }

    /**
     * Test creating a user.
     */
    public function test_can_create_user(): void
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123'
        ];

        $response = $this->actingAs($this->user)
                        ->postJson('/api/users', $userData);

        $response->assertStatus(201)
                ->assertJsonFragment(['name' => 'John Doe']);

        $this->assertDatabaseHas('users', ['name' => 'John Doe', 'email' => 'john@example.com']);
    }

    /**
     * Test getting a specific user.
     */
    public function test_can_get_user(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($this->user)
                        ->getJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                ->assertJsonFragment(['id' => $user->id]);
    }

    /**
     * Test updating a user.
     */
    public function test_can_update_user(): void
    {
        $user = User::create([
            'name' => 'Original User',
            'email' => 'original@example.com',
            'password' => Hash::make('password'),
        ]);
        
        $updateData = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com'
        ];

        $response = $this->actingAs($this->user)
                        ->putJson("/api/users/{$user->id}", $updateData);

        $response->assertStatus(200)
                ->assertJsonFragment(['name' => 'Jane Doe']);

        $this->assertDatabaseHas('users', $updateData);
    }

    /**
     * Test deleting a user.
     */
    public function test_can_delete_user(): void
    {
        $user = User::create([
            'name' => 'Delete User',
            'email' => 'delete@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($this->user)
                        ->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                ->assertJsonFragment(['message' => 'User deleted successfully']);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
