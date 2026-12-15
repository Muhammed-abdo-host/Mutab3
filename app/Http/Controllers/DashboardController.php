<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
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

        $statusCounts = (clone $query)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $latestTickets = (clone $query)
            ->with(['requester', 'assignee', 'department'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', [
            'managementDashboard' => false,
            'statusCounts' => $statusCounts,
            'latestTickets' => $latestTickets,
            'statusCases' => Status::cases(),
        ]);
    }
}
