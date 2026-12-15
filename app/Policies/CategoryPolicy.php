<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active
            && $user->role !== Role::Management;
    }

    public function view(User $user, Category $category): bool
    {
        if (! $user->is_active || $user->role === Role::Management) {
            return false;
        }

        return $user->role === Role::Admin || $category->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->role === Role::Admin;
    }

    public function update(User $user, Category $category): bool
    {
        return $user->is_active
            && $user->role === Role::Admin;
    }

    public function delete(User $user, Category $category): bool
    {
        return false;
    }
}
