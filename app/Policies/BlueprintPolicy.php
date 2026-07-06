<?php

namespace App\Policies;

use App\Models\Blueprint;
use App\Models\User;

class BlueprintPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Blueprint $blueprint): bool
    {
        return $blueprint->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Blueprint $blueprint): bool
    {
        return $blueprint->user_id === $user->id;
    }

    public function delete(User $user, Blueprint $blueprint): bool
    {
        return $blueprint->user_id === $user->id;
    }

    public function duplicate(User $user, Blueprint $blueprint): bool
    {
        return $blueprint->user_id === $user->id;
    }
}
