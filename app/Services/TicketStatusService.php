<?php

namespace App\Services;

use App\Enums\Status;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketStatusService
{
    private const ALLOWED_TRANSITIONS = [
        'open' => ['assigned'],
        'assigned' => ['in_progress'],
        'in_progress' => ['on_hold', 'closed'],
        'on_hold' => ['in_progress'],
        'closed' => [],
    ];

    public function transition(
        Ticket $ticket,
        Status $targetStatus,
        ?string $closingNote = null
    ): Ticket {
        return DB::transaction(function () use ($ticket, $targetStatus, $closingNote) {
            $lockedTicket = Ticket::query()
                ->whereKey($ticket->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $lockedTicket->status;

            if (! $currentStatus instanceof Status) {
                throw new \LogicException('Ticket status must be cast to the Status enum.');
            }

            $allowedTargets = self::ALLOWED_TRANSITIONS[$currentStatus->value];

            if (! in_array($targetStatus->value, $allowedTargets, true)) {
                throw ValidationException::withMessages([
                    'status' => "لا يمكن نقل التذكرة من {$currentStatus->value} إلى {$targetStatus->value}.",
                ]);
            }

            if (
                in_array($targetStatus, [Status::Assigned, Status::InProgress], true)
                && $lockedTicket->assignee_id === null
            ) {
                throw ValidationException::withMessages([
                    'status' => 'لازم يتعيّن فني للتذكرة قبل بدء معالجتها.',
                ]);
            }

            $lockedTicket->status = $targetStatus;

            if ($targetStatus === Status::Closed) {
                $lockedTicket->closed_at = now();
                $lockedTicket->closing_note = $closingNote;
            }

            $lockedTicket->save();

            return $lockedTicket->refresh();
        });
    }
}
