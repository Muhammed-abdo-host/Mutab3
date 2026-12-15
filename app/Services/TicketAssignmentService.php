<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketAssignmentService
{
    public function assign(Ticket $ticket, User $technician): Ticket
    {
        return DB::transaction(function () use ($ticket, $technician) {
            $lockedTicket = Ticket::query()
                ->whereKey($ticket->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTicket->status === Status::Closed) {
                throw ValidationException::withMessages([
                    'assignee_id' => 'لا يمكن تعيين فني لتذكرة مقفولة.',
                ]);
            }

            if (! $technician->is_active || $technician->role !== Role::Technician) {
                throw ValidationException::withMessages([
                    'assignee_id' => 'لازم تختار فنيًا نشطًا.',
                ]);
            }

            if (
                $lockedTicket->department_id === null
                || $technician->department_id !== $lockedTicket->department_id
            ) {
                throw ValidationException::withMessages([
                    'assignee_id' => 'الفني لازم يكون من نفس قسم التذكرة.',
                ]);
            }

            $lockedTicket->assignee_id = $technician->id;

            if ($lockedTicket->status === Status::Open) {
                $lockedTicket->status = Status::Assigned;
            }

            $lockedTicket->save();

            return $lockedTicket->refresh();
        });
    }
}
