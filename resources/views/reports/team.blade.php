<x-app-layout>
    @php
        $closedTrend = $closedPercentage === null
            ? 'لا توجد تذاكر جديدة في هذا الشهر'
            : $closedPercentage.'% من التذاكر الجديدة';
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm text-muted">{{ $isAdminReport ? 'الأدمن' : 'مشرف القسم' }}</p>
                <h1 class="mt-1 text-2xl font-bold">تقرير القسم</h1>
                <p class="mt-1 text-sm text-muted">{{ $departmentName }} · {{ $monthLabel }}</p>
            </div>
            <form method="GET" action="{{ route('reports.team') }}" class="flex items-end gap-2">
                <label for="month" class="text-sm font-medium">الشهر</label>
                <select id="month" name="month" onchange="this.form.submit()" class="rounded-xl border-line bg-white text-sm focus:border-brand focus:ring-brand">
                    @foreach ($availableMonths as $month)
                        <option value="{{ $month->format('Y-m') }}" @selected($monthValue === $month->format('Y-m'))>{{ $month->locale('ar')->translatedFormat('F Y') }}</option>
                    @endforeach
                </select>
                @error('month')<span class="text-sm text-red-600">{{ $message }}</span>@enderror
            </form>
        </div>
    </x-slot>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="ملخص تقرير القسم">
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">تذاكر جديدة</p>
            <p class="mt-2 text-3xl font-bold tabular-nums">{{ number_format($newTickets) }}</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">مغلقة</p>
            <p class="mt-2 text-3xl font-bold tabular-nums">{{ number_format($closedTickets) }}</p>
            <p class="mt-3 inline-flex rounded-full bg-page px-2.5 py-1 text-xs text-muted">{{ $closedTrend }}</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">متوسط وقت الحل</p>
            <p class="mt-2 text-3xl font-bold tabular-nums">{{ $averageResolutionDays === null ? '—' : number_format($averageResolutionDays, 1).' يوم' }}</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-sm text-muted">متأخرة</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-red-700">{{ number_format($lateTickets) }}</p>
            <p class="mt-3 inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs text-red-700">تحتاج متابعة</p>
        </article>
    </section>

    <section class="mt-5 grid gap-4 xl:grid-cols-2">
        <article class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-6">
            <h2 class="font-bold">حسب الفني</h2>
            <div class="mt-5 space-y-5">
                @forelse ($ticketsByTechnician as $technician)
                    <div>
                        <div class="mb-2 flex justify-between gap-3 text-sm">
                            <span class="truncate text-muted">{{ $technician['name'] }}</span>
                            <span class="font-semibold tabular-nums">{{ number_format($technician['total']) }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-brand" style="width: {{ $technician['width'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-muted">لا توجد تذاكر معيّنة لفنيين خلال هذا الشهر.</p>
                @endforelse
            </div>
        </article>

        <article class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-6">
            <h2 class="font-bold">حسب التصنيف</h2>
            <div class="mt-5 space-y-5">
                @forelse ($ticketsByCategory as $category)
                    <div>
                        <div class="mb-2 flex justify-between gap-3 text-sm">
                            <span class="truncate text-muted">{{ $category['name'] }}</span>
                            <span class="font-semibold tabular-nums">{{ number_format($category['total']) }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-brand" style="width: {{ $category['width'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-muted">لا توجد تصنيفات لعرضها خلال هذا الشهر.</p>
                @endforelse
            </div>
        </article>
    </section>
</x-app-layout>
