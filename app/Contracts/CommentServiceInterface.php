<?php

namespace App\Contracts;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Collection;

interface CommentServiceInterface
{
    /**
     * Get all comments with user and post relationships.
     */
    public function getAllComments(): Collection;

    /**
     * Create a new comment.
     */
    public function createComment(array $data): Comment;

    /**
     * Find comment by ID with user and post relationships.
     */
    public function findComment(int $id): Comment;

    /**
     * Update comment.
     */
    public function updateComment(Comment $comment, array $data): Comment;

    /**
     * Delete comment.
     */
    public function deleteComment(Comment $comment): bool;
} 