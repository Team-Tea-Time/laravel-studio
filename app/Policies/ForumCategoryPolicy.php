<?php

namespace App\Policies;

use Illuminate\Foundation\Auth\User;

use TeamTeaTime\Forum\Models\Category;
use TeamTeaTime\Forum\Policies\CategoryPolicy;

class ForumCategoryPolicy extends CategoryPolicy
{
    public function view(User $user, Category $category): bool
    {
        return $category->id == 1 && ($user->id == 1 || $user->id == 2);
    }

    public function createThreadsWithoutApproval(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function approveThreads(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function deleteThreads(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function restoreThreads(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function moveThreadsFrom(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function moveThreadsTo(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function lockThreads(User $user, Category $category): bool
    {
        return $user->id == 1;
    }

    public function pinThreads(User $user, Category $category): bool
    {
        return $user->id == 1;
    }
}
