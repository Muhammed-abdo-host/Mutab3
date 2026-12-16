<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = request()->user();

        if ($user->role === Role::Management) {
            return view('dashboard', [
                'managementDashboard' => true,
            ]);
        }

        $query = Ticket::query();

        match ($user->role) {
            Role::Employee => $query->where('requester_id', $user->id),
            Role::Technician => $query->where('assignee_id', $user->id),
            Role::TeamLead => $user->department_id
                ? $query->where('department_id', $user->department_id)
                : $query->whereRaw('1 = 0'),
            Role::Admin => $query,
            Role::Management => $query->whereRaw('1 = 0'),
        };

        $latestTickets = (clone $query)
            ->with(['requester', 'assignee', 'department'])
            ->latest()
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $statusCounts = collect(Status::cases())
            ->mapWithKeys(fn (Status $status): array => [
                $status->value => (clone $query)->where('status', $status->value)->count(),
            ]);

        return view('dashboard', [
            'managementDashboard' => false,
            'latestTickets' => $latestTickets,
            'statusCounts' => $statusCounts,
            'totalTickets' => (clone $query)->count(),
            'unassignedTickets' => (clone $query)->whereNull('assignee_id')->count(),
            'categories' => Category::query()
                ->where('is_active', true)
                ->whereHas('department', fn ($departmentQuery) => $departmentQuery->where('is_active', true))
                ->orderBy('name')
                ->limit(6)
                ->get(),
        ]);
    }
}
