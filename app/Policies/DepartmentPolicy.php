<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active
            && $user->role !== Role::Management;
    }

    public function view(User $user, Department $department): bool
    {
        if (! $user->is_active || $user->role === Role::Management) {
            return false;
        }

        return $user->role === Role::Admin || $department->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->role === Role::Admin;
    }

    public function update(User $user, Department $department): bool
    {
        return $user->is_active
            && $user->role === Role::Admin;
    }

    public function delete(User $user, Department $department): bool
    {
        return false;
    }
}
