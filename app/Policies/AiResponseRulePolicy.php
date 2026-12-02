<?php

namespace App\Policies;

use App\Models\AiResponseRule;
use App\Models\User;

class AiResponseRulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, AiResponseRule $aiResponseRule): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, AiResponseRule $aiResponseRule): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, AiResponseRule $aiResponseRule): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
