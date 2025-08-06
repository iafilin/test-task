<?php

namespace App\Contracts;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

interface PostServiceInterface
{
    /**
     * Get all posts with user relationship.
     */
    public function getAllPosts(): Collection;

    /**
     * Create a new post.
     */
    public function createPost(array $data): Post;

    /**
     * Find post by ID with user relationship.
     */
    public function findPost(int $id): Post;

    /**
     * Update post.
     */
    public function updatePost(Post $post, array $data): Post;

    /**
     * Delete post.
     */
    public function deletePost(Post $post): bool;

    /**
     * Get post's comments.
     */
    public function getPostComments(Post $post): Collection;
} 