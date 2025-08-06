<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    /**
     * Get all records.
     */
    public function all(): Collection;

    /**
     * Find record by ID.
     */
    public function find(int $id): ?Model;

    /**
     * Create a new record.
     */
    public function create(array $data): Model;

    /**
     * Update record.
     */
    public function update(Model $model, array $data): Model;

    /**
     * Delete record.
     */
    public function delete(Model $model): bool;
} 