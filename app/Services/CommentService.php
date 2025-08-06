<?php

namespace App\Services;

use App\Contracts\CommentServiceInterface;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Collection;

class CommentService implements CommentServiceInterface
{
    /**
     * Get all comments with user and post relationships.
     */
    public function getAllComments(): Collection
    {
        return Comment::with(['user', 'post'])->get();
    }

    /**
     * Create a new comment.
     */
    public function createComment(array $data): Comment
    {
        return Comment::create($data);
    }

    /**
     * Find comment by ID with user and post relationships.
     */
    public function findComment(int $id): Comment
    {
        return Comment::with(['user', 'post'])->findOrFail($id);
    }

    /**
     * Update comment.
     */
    public function updateComment(Comment $comment, array $data): Comment
    {
        $comment->update($data);
        return $comment->load(['user', 'post']);
    }

    /**
     * Delete comment.
     */
    public function deleteComment(Comment $comment): bool
    {
        return $comment->delete();
    }
} 