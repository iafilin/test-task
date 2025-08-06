<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    /**
     * Get all users.
     */
    public function getAllUsers(): Collection;

    /**
     * Create a new user.
     */
    public function createUser(array $data): User;

    /**
     * Find user by ID.
     */
    public function findUser(int $id): User;

    /**
     * Update user.
     */
    public function updateUser(User $user, array $data): User;

    /**
     * Delete user.
     */
    public function deleteUser(User $user): bool;

    /**
     * Get user's posts.
     */
    public function getUserPosts(User $user): Collection;

    /**
     * Get user's comments.
     */
    public function getUserComments(User $user): Collection;
} 