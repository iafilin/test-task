<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ReadableInterface
{
    /**
     * Get all records.
     */
    public function getAll(): Collection;

    /**
     * Find record by ID.
     */
    public function findById(int $id);
} 