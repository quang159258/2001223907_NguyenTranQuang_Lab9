<?php
// app/Policies/ArticlePolicy.php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Article $article): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user !== null;
    }

    public function update(User $user, Article $article): bool
    {
        // Sử dụng getKey() thay vì id
        return $article->user_id === $user->getKey() || $user->is_admin;
    }

    public function delete(User $user, Article $article): bool
    {
        return $article->user_id === $user->getKey() || $user->is_admin;
    }

    public function restore(User $user, Article $article): bool
    {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Article $article): bool
    {
        return $user->is_admin;
    }
}