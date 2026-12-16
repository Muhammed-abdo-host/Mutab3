<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Enums\Role;
use App\Enums\Status;
use App\Models\Department;
use App\Models\Ticket;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class MonthlyReportController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user->is_active && in_array($user->role, [Role::Admin, Role::Management], true),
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
        $previousMonthStart = $monthStart->subMonth();
        $monthEnd = $nextMonthStart->subSecond();

        $ticketsInMonth = Ticket::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonthStart);

        $newTickets = (clone $ticketsInMonth)->count();
        $previousMonthTickets = Ticket::query()
            ->where('created_at', '>=', $previousMonthStart)
            ->where('created_at', '<', $monthStart)
            ->count();

        $newTicketsChangePercent = $previousMonthTickets > 0
            ? (int) round((($newTickets - $previousMonthTickets) / $previousMonthTickets) * 100)
            : null;

        $closedTickets = Ticket::query()
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $monthStart)
            ->where('closed_at', '<', $nextMonthStart)
            ->count();

        $averageResolutionSeconds = Ticket::query()
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $monthStart)
            ->where('closed_at', '<', $nextMonthStart)
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, created_at, closed_at)) as average_seconds')
            ->value('average_seconds');

        $averageResolutionDays = $averageResolutionSeconds === null
            ? null
            : round((float) $averageResolutionSeconds / 86400, 1);

        $unresolvedAfterOneDay = (clone $ticketsInMonth)
            ->where('status', '!=', Status::Closed->value)
            ->where('created_at', '<=', now()->subDay())
            ->count();

        $priorityCounts = (clone $ticketsInMonth)
            ->selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $priorityCounts = collect(Priority::cases())
            ->mapWithKeys(fn (Priority $priority): array => [
                $priority->value => (int) ($priorityCounts[$priority->value] ?? 0),
            ]);

        $priorityColors = [
            Priority::Urgent->value => '#dc3f36',
            Priority::Normal->value => '#f3a529',
            Priority::Low->value => '#438be7',
        ];
        $totalPriorities = $priorityCounts->sum();
        $priorityStops = [];
        $stop = 0.0;

        foreach ($priorityCounts as $priority => $count) {
            $nextStop = $totalPriorities > 0
                ? $stop + (($count / $totalPriorities) * 100)
                : 100;

            $priorityStops[] = sprintf('%s %.2f%% %.2f%%', $priorityColors[$priority], $stop, $nextStop);
            $stop = $nextStop;
        }

        $priorityChartStyle = $totalPriorities > 0
            ? 'conic-gradient('.implode(', ', $priorityStops).')'
            : 'conic-gradient(#e5e8eb 0% 100%)';

        $chartEnd = $monthStart->isSameMonth(now())
            ? CarbonImmutable::now()->endOfDay()
            : $monthEnd;
        $chartStart = $chartEnd->startOfDay()->subDays(9);

        if ($chartStart < $monthStart) {
            $chartStart = $monthStart;
        }

        $dailyCounts = (clone $ticketsInMonth)
            ->where('created_at', '>=', $chartStart)
            ->where('created_at', '<=', $chartEnd)
            ->selectRaw('DATE(created_at) as report_date, COUNT(*) as total')
            ->groupBy('report_date')
            ->orderBy('report_date')
            ->pluck('total', 'report_date');

        $dailyTickets = new Collection;

        for ($date = $chartStart->startOfDay(); $date <= $chartEnd->startOfDay(); $date = $date->addDay()) {
            $dailyTickets->push([
                'label' => $date->format('j'),
                'total' => (int) ($dailyCounts[$date->toDateString()] ?? 0),
            ]);
        }

        $maximumDailyTickets = max(1, (int) $dailyTickets->max('total'));
        $dailyTickets = $dailyTickets->map(fn (array $day): array => [
            ...$day,
            'height' => max(8, (int) round(($day['total'] / $maximumDailyTickets) * 100)),
        ]);

        $departmentCounts = (clone $ticketsInMonth)
            ->selectRaw('department_id, COUNT(*) as total')
            ->groupBy('department_id')
            ->pluck('total', 'department_id');

        $departments = Department::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Department $department): array => [
                'name' => $department->name,
                'total' => (int) ($departmentCounts[$department->id] ?? 0),
            ])
            ->sortByDesc('total')
            ->values();

        $maximumDepartmentTickets = max(1, (int) $departments->max('total'));
        $departments = $departments->map(fn (array $department): array => [
            ...$department,
            'width' => (int) round(($department['total'] / $maximumDepartmentTickets) * 100),
        ]);

        $availableMonths = collect(range(0, 11))
            ->map(fn (int $offset): CarbonImmutable => CarbonImmutable::now()->startOfMonth()->subMonths($offset));

        if (! $availableMonths->contains(fn (CarbonImmutable $month): bool => $month->format('Y-m') === $monthValue)) {
            $availableMonths = $availableMonths
                ->push($monthStart)
                ->sortByDesc(fn (CarbonImmutable $month): string => $month->format('Y-m'));
        }

        return view('reports.monthly', [
            'monthValue' => $monthValue,
            'monthLabel' => $monthStart->locale('ar')->translatedFormat('F Y'),
            'availableMonths' => $availableMonths,
            'newTickets' => $newTickets,
            'newTicketsChangePercent' => $newTicketsChangePercent,
            'closedTickets' => $closedTickets,
            'averageResolutionDays' => $averageResolutionDays,
            'unresolvedAfterOneDay' => $unresolvedAfterOneDay,
            'priorityCounts' => $priorityCounts,
            'priorityChartStyle' => $priorityChartStyle,
            'dailyTickets' => $dailyTickets,
            'departments' => $departments,
            'isAdminReport' => $user->role === Role::Admin,
        ]);
    }
}
