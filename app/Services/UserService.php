<?php

namespace App\Services;

use App\Contracts\UserServiceInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService implements UserServiceInterface
{
    /**
     * Get all users.
     */
    public function getAllUsers(): Collection
    {
        return User::all();
    }

    /**
     * Create a new user.
     */
    public function createUser(array $data): User
    {
        return User::create($data);
    }

    /**
     * Find user by ID.
     */
    public function findUser(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Update user.
     */
    public function updateUser(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }

    /**
     * Delete user.
     */
    public function deleteUser(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Get user's posts.
     */
    public function getUserPosts(User $user): Collection
    {
        return $user->posts;
    }

    /**
     * Get user's comments.
     */
    public function getUserComments(User $user): Collection
    {
        return $user->comments;
    }
} 