<?php

namespace App\Policies;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->role !== Role::Management;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        if(! $user->is_active)
            {
                return false;
            }
            return match ($user->role)
            {
                Role::Employee=>
                $ticket->requester_id === $user->id,

                Role::Technician=>
                $ticket->assignee_id === $user->id,

                Role::TeamLead=>
                $ticket->department_id !== null && $ticket->department_id === $user->department_id,

                Role::Admin=>true,

                Role::Management=>false,
            };
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->is_active && $user->role !== Role::Management;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        return $user->is_active
        && $user->role === Role::Employee
        && $ticket->requester_id === $user->id
        && $ticket->assignee_id === null
        && $ticket->status === Status::Open;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return false;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        if(! $user->is_active)
            {
                return false;
            }

            return match ($user->role)
            {
                Role::TeamLead=>
                $user->department_id !== null
                && $ticket->department_id === $user->department_id
                && $ticket->status !== Status::Closed,


                Role::Admin=>
                $ticket->status !== Status::Closed,

                default=>false,
            };
    }
    public function changeStatus(User $user, Ticket $ticket): bool
    {
        if (! $user->is_active || $ticket->status === Status::Closed) {
            return false;
        }

        return match ($user->role) {
            Role::Technician =>
                $ticket->assignee_id === $user->id,

            Role::TeamLead =>
                $user->department_id !== null
                && $ticket->department_id === $user->department_id,

            Role::Admin => true,

            default => false,
        };
    }
    public function close(User $user, Ticket $ticket): bool
    {
        return $user->is_active
            && $user->role === Role::Technician
            && $ticket->assignee_id === $user->id
            && $ticket->status === Status::InProgress;
    }
    public function comment(User $user, Ticket $ticket): bool
    {
        if (! $user->is_active || $ticket->status === Status::Closed) {
            return false;
        }

        return match ($user->role) {
            Role::Employee =>
                $ticket->requester_id === $user->id,

            Role::Technician =>
                $ticket->assignee_id === $user->id,

            Role::TeamLead =>
                $user->department_id !== null
                && $ticket->department_id === $user->department_id,

            Role::Admin => true,

            Role::Management => false,
        };
    }
    public function changePriority(User $user, Ticket $ticket): bool
    {
        if (! $user->is_active || $ticket->status === Status::Closed) {
            return false;
        }

        return match ($user->role) {
            Role::TeamLead =>
                $user->department_id !== null
                && $ticket->department_id === $user->department_id,

            Role::Admin => true,

            default => false,
        };
    }
}
