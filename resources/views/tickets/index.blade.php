<x-app-layout>
    @php
        $user = auth()->user();
        $role = $user->role->value;
        $statusLabels = ['open' => 'مفتوحة', 'assigned' => 'مُعيّنة', 'in_progress' => 'قيد المعالجة', 'on_hold' => 'مؤجلة', 'closed' => 'مغلقة'];
        $statusColors = ['open' => 'bg-violet-50 text-violet-700', 'assigned' => 'bg-blue-50 text-blue-700', 'in_progress' => 'bg-teal-50 text-teal-700', 'on_hold' => 'bg-amber-50 text-amber-700', 'closed' => 'bg-emerald-50 text-emerald-700'];
        $priorityLabels = ['urgent' => 'حرجة', 'normal' => 'عادية', 'low' => 'منخفضة'];
        $priorityColors = ['urgent' => 'text-red-600', 'normal' => 'text-amber-600', 'low' => 'text-slate-400'];
        $pageTitle = ['employee' => 'تذاكري', 'technician' => 'مهامي', 'team_lead' => 'تذاكر القسم', 'admin' => 'كل التذاكر'][$role] ?? 'التذاكر';
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm text-muted">الرئيسية / {{ $pageTitle }}</p>
                <h1 class="mt-1 text-2xl font-bold">{{ $pageTitle }}</h1>
                <p class="mt-1 text-sm text-muted">تابع الحالة والأولوية وآخر تحديث لكل تذكرة.</p>
            </div>
            @can('create', \App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">تذكرة جديدة</a>
            @endcan
        </div>
    </x-slot>

    <form method="GET" action="{{ route('tickets.index') }}" class="mb-5 grid gap-3 rounded-2xl border border-line bg-white p-4 shadow-card sm:grid-cols-[minmax(220px,1fr)_180px_180px_auto] sm:items-end">
        <label class="text-sm font-medium" for="search">بحث برقم التذكرة أو العنوان
            <input id="search" name="search" value="{{ request('search') }}" type="search" maxlength="255" placeholder="اكتب رقمًا أو عنوانًا" class="mt-2 block w-full rounded-xl border-line text-sm focus:border-brand focus:ring-brand">
        </label>
        <label class="text-sm font-medium" for="status">الحالة
            <select id="status" name="status" class="mt-2 block w-full rounded-xl border-line text-sm focus:border-brand focus:ring-brand">
                <option value="">الكل</option>
                @foreach (\App\Enums\Status::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $statusLabels[$status->value] }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-medium" for="priority">الأولوية
            <select id="priority" name="priority" class="mt-2 block w-full rounded-xl border-line text-sm focus:border-brand focus:ring-brand">
                <option value="">الكل</option>
                @foreach (\App\Enums\Priority::cases() as $priority)
                    <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>{{ $priorityLabels[$priority->value] }}</option>
                @endforeach
            </select>
        </label>
        <button class="rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">تصفية</button>
    </form>

    <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
        <div class="flex items-center justify-between border-b border-line px-5 py-4">
            <h2 class="font-bold">{{ $pageTitle }}</h2>
            <span class="text-xs text-muted">{{ number_format($tickets->total()) }} تذكرة</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-[850px] w-full text-right text-sm">
                <thead class="bg-page text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">الرقم</th>
                        <th class="px-4 py-3 font-medium">العنوان</th>
                        <th class="px-4 py-3 font-medium">الأولوية</th>
                        <th class="px-4 py-3 font-medium">الحالة</th>
                        <th class="px-4 py-3 font-medium">الفني</th>
                        <th class="px-4 py-3 font-medium">آخر تحديث</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($tickets as $ticket)
                        <tr class="transition hover:bg-page/60">
                            <td class="whitespace-nowrap px-4 py-4 text-muted">#{{ $ticket->id }}</td>
                            <td class="max-w-sm px-4 py-4">
                                <a href="{{ route('tickets.show', $ticket) }}" class="block truncate font-semibold text-ink hover:text-brand">{{ $ticket->title }}</a>
                                @if (auth()->user()->role->value === 'admin' || auth()->user()->role->value === 'team_lead')
                                    <span class="mt-1 block text-xs text-muted">{{ $ticket->department?->name }} · {{ $ticket->requester?->name }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="font-semibold {{ $priorityColors[$ticket->priority->value] }}">▮▮▮</span>
                                <span class="mr-2">{{ $priorityLabels[$ticket->priority->value] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$ticket->status->value] }}">{{ $statusLabels[$ticket->status->value] }}</span></td>
                            <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $ticket->assignee?->name ?? 'في انتظار التعيين' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $ticket->updated_at?->locale('ar')->diffForHumans() }}</td>
                            <td class="whitespace-nowrap px-4 py-4"><a class="font-semibold text-brand hover:underline" href="{{ route('tickets.show', $ticket) }}">عرض</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center text-muted">مفيش تذاكر مطابقة للفلاتر.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-5">{{ $tickets->links() }}</div>
</x-app-layout>
