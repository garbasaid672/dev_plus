<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAssistant();
    }

    public function view(User $user, Article $article): bool
    {
        return $user->isAdmin() || $user->isAssistant();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAssistant();
    }

    public function update(User $user, Article $article): bool
    {
        return $user->isAdmin() || $user->isAssistant();
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin() || $user->isAssistant();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAssistant();
    }
}
