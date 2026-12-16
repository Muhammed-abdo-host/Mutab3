<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Ticket;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class TeamReportController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user->is_active && in_array($user->role, [Role::Admin, Role::TeamLead], true),
            403,
        );

        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $monthValue = $validated['month'] ?? now()->format('Y-m');

        if ($monthValue > now()->format('Y-m')) {
            return back()
                ->withErrors(['month' => 'اختار الشهر الحالي أو شهرًا سابقًا.'])
                ->withInput();
        }

        $monthStart = CarbonImmutable::createFromFormat('!Y-m', $monthValue);
        $nextMonthStart = $monthStart->addMonth();
        $monthEnd = $nextMonthStart->subSecond();

        $ticketsInMonth = Ticket::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonthStart);

        if ($user->role === Role::TeamLead) {
            $user->department_id
                ? $ticketsInMonth->where('department_id', $user->department_id)
                : $ticketsInMonth->whereRaw('1 = 0');
        }

        $newTickets = (clone $ticketsInMonth)->count();

        $closedTickets = (clone $ticketsInMonth)
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $monthStart)
            ->where('closed_at', '<', $nextMonthStart)
            ->count();

        $averageResolutionSeconds = (clone $ticketsInMonth)
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $monthStart)
            ->where('closed_at', '<', $nextMonthStart)
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, created_at, closed_at)) as average_seconds')
            ->value('average_seconds');

        $averageResolutionDays = $averageResolutionSeconds === null
            ? null
            : round((float) $averageResolutionSeconds / 86400, 1);

        $lateTickets = (clone $ticketsInMonth)
            ->where('status', '!=', Status::Closed->value)
            ->where('created_at', '<=', now()->subDay())
            ->count();

        $categoryQuery = DB::table('tickets')
            ->join('categories', 'tickets.category_id', '=', 'categories.id')
            ->where('tickets.created_at', '>=', $monthStart)
            ->where('tickets.created_at', '<', $nextMonthStart);

        $technicianQuery = DB::table('tickets')
            ->join('users', 'tickets.assignee_id', '=', 'users.id')
            ->where('tickets.created_at', '>=', $monthStart)
            ->where('tickets.created_at', '<', $nextMonthStart);

        if ($user->role === Role::TeamLead) {
            if ($user->department_id === null) {
                $categoryQuery->whereRaw('1 = 0');
                $technicianQuery->whereRaw('1 = 0');
            } else {
                $categoryQuery->where('tickets.department_id', $user->department_id);
                $technicianQuery->where('tickets.department_id', $user->department_id);
            }
        }

        $ticketsByCategory = $categoryQuery
            ->select('categories.name')
            ->selectRaw('COUNT(tickets.id) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $ticketsByTechnician = $technicianQuery
            ->select('users.name')
            ->selectRaw('COUNT(tickets.id) as total')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $ticketsByCategory = $this->addBarWidths($ticketsByCategory);
        $ticketsByTechnician = $this->addBarWidths($ticketsByTechnician);

        $availableMonths = collect(range(0, 11))
            ->map(fn (int $offset): CarbonImmutable => CarbonImmutable::now()->startOfMonth()->subMonths($offset));

        if (! $availableMonths->contains(fn (CarbonImmutable $month): bool => $month->format('Y-m') === $monthValue)) {
            $availableMonths = $availableMonths
                ->push($monthStart)
                ->sortByDesc(fn (CarbonImmutable $month): string => $month->format('Y-m'));
        }

        return view('reports.team', [
            'monthValue' => $monthValue,
            'monthLabel' => $monthStart->locale('ar')->translatedFormat('F Y'),
            'availableMonths' => $availableMonths,
            'newTickets' => $newTickets,
            'closedTickets' => $closedTickets,
            'closedPercentage' => $newTickets > 0 ? (int) round(($closedTickets / $newTickets) * 100) : null,
            'averageResolutionDays' => $averageResolutionDays,
            'lateTickets' => $lateTickets,
            'ticketsByCategory' => $ticketsByCategory,
            'ticketsByTechnician' => $ticketsByTechnician,
            'isAdminReport' => $user->role === Role::Admin,
            'departmentName' => $user->role === Role::Admin
                ? 'كل الأقسام'
                : $user->department?->name,
        ]);
    }

    /** @param Collection<int, object{name: string, total: int|string}> $rows */
    private function addBarWidths(Collection $rows): Collection
    {
        $maximum = max(1, (int) $rows->max('total'));

        return $rows->map(fn (object $row): array => [
            'name' => $row->name,
            'total' => (int) $row->total,
            'width' => (int) round(((int) $row->total / $maximum) * 100),
        ]);
    }
}
