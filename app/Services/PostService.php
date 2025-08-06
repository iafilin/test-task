<?php

namespace App\Services;

use App\Contracts\PostServiceInterface;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

class PostService implements PostServiceInterface
{
    /**
     * Get all posts with user relationship.
     */
    public function getAllPosts(): Collection
    {
        return Post::with('user')->get();
    }

    /**
     * Create a new post.
     */
    public function createPost(array $data): Post
    {
        return Post::create($data);
    }

    /**
     * Find post by ID with user relationship.
     */
    public function findPost(int $id): Post
    {
        return Post::with('user')->findOrFail($id);
    }

    /**
     * Update post.
     */
    public function updatePost(Post $post, array $data): Post
    {
        $post->update($data);
        return $post->load('user');
    }

    /**
     * Delete post.
     */
    public function deletePost(Post $post): bool
    {
        return $post->delete();
    }

    /**
     * Get post's comments.
     */
    public function getPostComments(Post $post): Collection
    {
        return $post->comments;
    }
} 