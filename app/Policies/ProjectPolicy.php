<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        if ($user->role === 'manager') {
            return true;
        }
        if ($user->role === 'architect') {
            return $user->projects->contains($project);
        }
        return false;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->role === 'manager';
    }

    // Add create, delete, etc., as needed
}