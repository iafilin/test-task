<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Get user with posts.
     */
    public function getUserWithPosts(int $id): ?User
    {
        return $this->model->with('posts')->find($id);
    }

    /**
     * Get user with comments.
     */
    public function getUserWithComments(int $id): ?User
    {
        return $this->model->with('comments')->find($id);
    }

    /**
     * Get user's posts.
     */
    public function getUserPosts(int $userId): Collection
    {
        $user = $this->find($userId);
        return $user ? $user->posts : collect();
    }

    /**
     * Get user's comments.
     */
    public function getUserComments(int $userId): Collection
    {
        $user = $this->find($userId);
        return $user ? $user->comments : collect();
    }
} 