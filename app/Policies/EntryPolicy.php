<?php

namespace App\Policies;

use App\Models\Entry;
use App\Models\User;

class EntryPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'architect';
    }

    public function update(User $user, Entry $entry): bool
    {
        return $user->id === $entry->architect_id || $user->role === 'manager';
    }

    public function delete(User $user, Entry $entry): bool
    {
        return $user->id === $entry->architect_id || $user->role === 'manager';
    }
}