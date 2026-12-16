<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AuditLogController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $this->authorize('viewAny', AuditLog::class);

        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'action' => ['nullable', 'string', 'max:120'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $monthValue = $filters['month'] ?? now()->format('Y-m');

        if ($monthValue > now()->format('Y-m')) {
            return back()
                ->withErrors(['month' => 'اختار الشهر الحالي أو شهرًا سابقًا.'])
                ->withInput();
        }

        $monthStart = CarbonImmutable::createFromFormat('!Y-m', $monthValue);
        $nextMonthStart = $monthStart->addMonth();

        $query = AuditLog::query()
            ->with('user')
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonthStart);

        if (! empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        $logs = $query->latest('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $availableMonths = collect(range(0, 11))
            ->map(fn (int $offset): CarbonImmutable => CarbonImmutable::now()->startOfMonth()->subMonths($offset));

        if (! $availableMonths->contains(fn (CarbonImmutable $month): bool => $month->format('Y-m') === $monthValue)) {
            $availableMonths->push($monthStart);
            $availableMonths = $availableMonths
                ->sortByDesc(fn (CarbonImmutable $month): string => $month->format('Y-m'))
                ->values();
        }

        $actions = AuditLog::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonthStart)
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $actors = User::query()
            ->whereIn('id', AuditLog::query()
                ->where('created_at', '>=', $monthStart)
                ->where('created_at', '<', $nextMonthStart)
                ->whereNotNull('user_id')
                ->select('user_id')
                ->distinct())
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('audit-logs.index', [
            'logs' => $logs,
            'monthValue' => $monthValue,
            'availableMonths' => $availableMonths,
            'actions' => $actions,
            'actors' => $actors,
        ]);
    }
}
