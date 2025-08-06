<?php

namespace App\Contracts;

interface WritableInterface
{
    /**
     * Create a new record.
     */
    public function create(array $data);

    /**
     * Update record.
     */
    public function update($model, array $data);

    /**
     * Delete record.
     */
    public function delete($model): bool;
} 