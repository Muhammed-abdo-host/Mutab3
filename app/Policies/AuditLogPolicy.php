<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active
            && $user->role === Role::Admin;
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->role === Role::Admin) {
            return true;
        }

        $auditable = $auditLog->auditable;

        return $auditable !== null
            && Gate::forUser($user)->allows('view', $auditable);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, AuditLog $auditLog): bool
    {
        return false;
    }

    public function delete(User $user, AuditLog $auditLog): bool
    {
        return false;
    }
}
