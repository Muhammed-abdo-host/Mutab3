<x-app-layout>
    @php
        $priorityLabels = ['urgent' => 'حرجة', 'normal' => 'عادية', 'low' => 'منخفضة'];
        $priorityColors = ['urgent' => 'bg-red-600', 'normal' => 'bg-amber-500', 'low' => 'bg-blue-500'];
        $previousTrend = $newTicketsChangePercent === null
            ? 'لا توجد بيانات للشهر السابق'
            : ($newTicketsChangePercent >= 0 ? '+' : '').$newTicketsChangePercent.'% عن الشهر السابق';
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm text-muted">{{ $isAdminReport ? 'الأدمن' : 'الإدارة العليا' }}</p>
                <h1 class="mt-1 text-2xl font-bold">التقرير الشهري</h1>
                <p class="mt-1 text-sm text-muted">ملخص أداء التذاكر خلال الشهر المحدد.</p>
            </div>
            <form method="GET" action="{{ route('reports.monthly') }}" class="flex items-end gap-2">
                <label for="month" class="text-sm font-medium">الشهر</label>
                <select id="month" name="month" onchange="this.form.submit()" class="rounded-xl border-line bg-white text-sm focus:border-brand focus:ring-brand">
                    @foreach ($availableMonths as $availableMonth)
                        <option value="{{ $availableMonth->format('Y-m') }}" @selected($monthValue === $availableMonth->format('Y-m'))>
                            {{ $availableMonth->locale('ar')->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
                @error('month')<span class="text-sm text-red-600">{{ $message }}</span>@enderror
            </form>
        </div>
    </x-slot>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="ملخص الشهر">
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">تذاكر جديدة</p>
            <p class="mt-2 text-3xl font-bold tabular-nums">{{ number_format($newTickets) }}</p>
            <p class="mt-3 inline-flex rounded-full bg-page px-2.5 py-1 text-xs text-muted">{{ $previousTrend }}</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">تذاكر مغلقة</p>
            <p class="mt-2 text-3xl font-bold tabular-nums">{{ number_format($closedTickets) }}</p>
            <p class="mt-3 inline-flex rounded-full bg-page px-2.5 py-1 text-xs text-muted">أُغلقت خلال {{ $monthLabel }}</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">متوسط وقت الحل</p>
            <p class="mt-2 text-3xl font-bold tabular-nums">{{ $averageResolutionDays === null ? '—' : number_format($averageResolutionDays, 1).' يوم' }}</p>
            <p class="mt-3 inline-flex rounded-full bg-page px-2.5 py-1 text-xs text-muted">للتذاكر المغلقة خلال الشهر</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">غير مغلقة بعد 24 ساعة</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-red-700">{{ number_format($unresolvedAfterOneDay) }}</p>
            <p class="mt-3 inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs text-red-700">تحتاج متابعة</p>
        </article>
    </section>

    <section class="mt-5 grid gap-4 xl:grid-cols-[minmax(0,1.8fr)_minmax(280px,0.95fr)]">
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold">التذاكر الجديدة يوميًا</h2>
                    <p class="mt-1 text-xs text-muted">آخر 10 أيام من {{ $monthLabel }}</p>
                </div>
                <span class="rounded-full bg-brand-light px-3 py-1 text-xs font-semibold text-brand-dark">{{ number_format($newTickets) }} تذكرة</span>
            </div>
            <div class="mt-7 flex h-44 items-end gap-2 border-b border-line px-1 sm:gap-3" role="img" aria-label="أعداد التذاكر الجديدة يوميًا">
                @foreach ($dailyTickets as $day)
                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[11px] tabular-nums text-muted">{{ $day['total'] ?: '' }}</span>
                        <div class="w-full max-w-10 rounded-t-md {{ $loop->last ? 'bg-brand' : 'bg-teal-200' }}" style="height: {{ $day['height'] }}%" title="اليوم {{ $day['label'] }}: {{ $day['total'] }} تذكرة"></div>
                        <span class="pb-2 text-[11px] tabular-nums text-muted">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-7">
                <h3 class="font-bold">حسب القسم</h3>
                <div class="mt-3 space-y-4">
                    @forelse ($departments as $department)
                        <div>
                            <div class="mb-2 flex justify-between gap-3 text-xs">
                                <span class="truncate text-muted">{{ $department['name'] }}</span>
                                <span class="font-semibold tabular-nums">{{ number_format($department['total']) }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-brand" style="width: {{ $department['width'] }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-muted">لا توجد أقسام لعرضها.</p>
                    @endforelse
                </div>
            </div>
        </article>

        <article class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-6">
            <h2 class="font-bold">حسب الأولوية</h2>
            <div class="mx-auto mt-6 grid h-44 w-44 place-items-center rounded-full" style="background: {{ $priorityChartStyle }}" role="img" aria-label="توزيع التذاكر حسب الأولوية">
                <div class="grid h-28 w-28 place-items-center rounded-full bg-white text-center">
                    <div><p class="text-2xl font-bold tabular-nums">{{ number_format($priorityCounts->sum()) }}</p><p class="text-xs text-muted">تذكرة</p></div>
                </div>
            </div>
            <div class="mt-6 divide-y divide-line">
                @foreach ($priorityCounts as $priority => $count)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full {{ $priorityColors[$priority] }}"></span>{{ $priorityLabels[$priority] }}</span>
                        <span class="font-semibold tabular-nums">{{ number_format($count) }}</span>
                    </div>
                @endforeach
            </div>
        </article>
    </section>
</x-app-layout>
