<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Models\Ticket;
use App\Services\TicketStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\TicketAssignmentService;
use Illuminate\Validation\Rules\Enum as EnumRule;

class TicketController extends Controller
{
    //
   public function updateStatus(
    Request $request,
    Ticket $ticket,
    TicketStatusService $ticketStatusService
): RedirectResponse {
    $validated = $request->validate([
        'status' => ['required', new EnumRule(Status::class)],
    ]);

    $targetStatus = Status::from($validated['status']);

    $ability = $targetStatus === Status::Closed
        ? 'close'
        : 'changeStatus';

    $this->authorize($ability, $ticket);

    $ticketStatusService->transition($ticket, $targetStatus);

    return back()->with('success', 'تم تحديث حالة التذكرة.');
}
public function assign(
    Request $request,
    Ticket $ticket,
    TicketAssignmentService $assignmentService
): RedirectResponse {
    $validated = $request->validate([
        'assignee_id' => ['required', 'integer', 'exists:users,id'],
    ]);

    $this->authorize('assign', $ticket);

    $technician = User::query()->findOrFail($validated['assignee_id']);

    $assignmentService->assign($ticket, $technician);

    return back()->with('success', 'تم تعيين الفني للتذكرة.');
}
}
