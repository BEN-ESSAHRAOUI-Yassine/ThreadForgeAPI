<?php

namespace App\Policies;

use App\Enums\RawContentStatus;
use App\Models\RawContent;
use App\Models\User;

class RawContentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, RawContent $rawContent): bool
    {
        return $rawContent->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function retry(User $user, RawContent $rawContent): bool
    {
        return $rawContent->user_id === $user->id
            && $rawContent->statut === RawContentStatus::Failed;
    }
}
