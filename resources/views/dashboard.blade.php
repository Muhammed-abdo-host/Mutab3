<x-app-layout>
    @php
        $user = auth()->user();
        $role = $user->role->value;
        $statusLabels = [
            'open' => 'مفتوحة',
            'assigned' => 'مُعيّنة',
            'in_progress' => 'قيد المعالجة',
            'on_hold' => 'مؤجلة',
            'closed' => 'مغلقة',
        ];
        $priorityLabels = ['urgent' => 'حرجة', 'normal' => 'عادية', 'low' => 'منخفضة'];
        $statusColors = [
            'open' => 'bg-violet-500',
            'assigned' => 'bg-blue-500',
            'in_progress' => 'bg-teal-700',
            'on_hold' => 'bg-amber-500',
            'closed' => 'bg-emerald-500',
        ];
        $priorityColors = ['urgent' => 'text-red-600', 'normal' => 'text-amber-600', 'low' => 'text-slate-400'];
    @endphp

    @if ($managementDashboard)
        <section class="rounded-2xl border border-line bg-white px-6 py-16 text-center shadow-card sm:px-10">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-brand-light text-xl text-brand" aria-hidden="true">▤</span>
            <h1 class="mt-5 text-xl font-bold">لوحة المعلومات</h1>
            <p class="mt-2 text-sm text-muted">الأرقام والملخصات متاحة في التقرير الشهري.</p>
            <a href="{{ route('reports.monthly') }}" class="mt-6 inline-flex rounded-xl bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark">فتح التقرير الشهري</a>
        </section>
    @else
        @if (in_array($role, ['technician', 'team_lead', 'admin'], true))
            <section class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-muted">{{ ['technician' => 'الفني', 'team_lead' => 'مشرف القسم', 'admin' => 'الأدمن'][$role] }}</p>
                    <h1 class="mt-1 text-2xl font-bold">{{ ['technician' => 'مهامي', 'team_lead' => 'تذاكر القسم', 'admin' => 'لوحة التحكم'][$role] }}</h1>
                    <p class="mt-1 text-sm text-muted">{{ $role === 'technician' ? 'التذاكر المعيّنة لك، والأولوية للعاجل.' : ($role === 'team_lead' ? 'تابع تذاكر قسمك والتذاكر التي تحتاج إلى تعيين.' : 'نظرة عامة على تذاكر النظام.') }}</p>
                </div>
                @can('create', \App\Models\Ticket::class)
                    <a href="{{ route('tickets.create') }}" class="rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">تذكرة جديدة</a>
                @endcan
            </section>
            <section @class([
                'mb-6 grid gap-3 sm:grid-cols-2',
                'xl:grid-cols-3' => $role === 'technician',
                'xl:grid-cols-4' => $role !== 'technician',
            ])>
                @if ($role === 'technician')
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">معيّنة لي</p><p class="mt-2 text-3xl font-bold">{{ $totalTickets }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">قيد المعالجة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['in_progress'] ?? 0 }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">مؤجلة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['on_hold'] ?? 0 }}</p></article>
                @elseif ($role === 'team_lead')
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">إجمالي تذاكر القسم</p><p class="mt-2 text-3xl font-bold">{{ $totalTickets }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">تحتاج تعيين</p><p class="mt-2 text-3xl font-bold text-amber-700">{{ $unassignedTickets }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">قيد المعالجة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['in_progress'] ?? 0 }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">مؤجلة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['on_hold'] ?? 0 }}</p></article>
                @else
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">إجمالي التذاكر</p><p class="mt-2 text-3xl font-bold">{{ $totalTickets }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">مفتوحة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['open'] ?? 0 }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">قيد المعالجة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['in_progress'] ?? 0 }}</p></article>
                    <article class="rounded-2xl border border-line bg-white p-5 shadow-card"><p class="text-sm text-muted">مغلقة</p><p class="mt-2 text-3xl font-bold">{{ $statusCounts['closed'] ?? 0 }}</p></article>
                @endif
            </section>
        @endif
        @if ($role === 'employee')
        <section class="-mx-4 -mt-6 mb-8 bg-[#093A36] px-5 py-10 text-center text-white sm:-mx-8 sm:px-8 sm:py-12">
            <h1 class="text-2xl font-bold sm:text-3xl">أهلًا {{ $user->name }}، كيف نقدر نساعدك؟</h1>
            <form method="GET" action="{{ route('tickets.index') }}" class="mx-auto mt-6 flex max-w-2xl items-center gap-3 rounded-xl bg-white px-4 py-2 text-slate-500 shadow-sm">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                </svg>
                <input name="search" type="search" placeholder="ابحث في تذاكرك" class="w-full border-0 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:ring-0" aria-label="ابحث في التذاكر">
            </form>
        </section>
        @endif

        @if ($role === 'employee')
        <section class="mb-7">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold">إنشاء طلب جديد</h2>
                @can('create', \App\Models\Ticket::class)
                    <a href="{{ route('tickets.create') }}" class="text-sm font-medium text-brand hover:underline">كل التصنيفات</a>
                @endcan
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                @forelse ($categories as $category)
                    <a href="{{ route('tickets.create', ['category_id' => $category->id]) }}" class="group rounded-xl border border-line bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand/40 hover:shadow-card">
                        @php
                            $categoryIconStyle = match (true) {
                                str_contains($category->name, 'كمبيوتر') => 'bg-violet-100 text-violet-700',
                                str_contains($category->name, 'شبكة') => 'bg-teal-100 text-teal-700',
                                str_contains($category->name, 'كهرباء') => 'bg-red-100 text-red-700',
                                str_contains($category->name, 'تكييف') => 'bg-blue-100 text-blue-700',
                                str_contains($category->name, 'حسابات') => 'bg-rose-100 text-rose-700',
                                str_contains($category->name, 'سباكة') => 'bg-cyan-100 text-cyan-700',
                                str_contains($category->name, 'طابعات') => 'bg-indigo-100 text-indigo-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <span class="mb-3 grid h-10 w-10 place-items-center rounded-xl {{ $categoryIconStyle }}">
                            @if (str_contains($category->name, 'كمبيوتر'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4M7 9h10"/></svg>
                            @elseif (str_contains($category->name, 'شبكة'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="5" r="2"/><circle cx="5" cy="18" r="2"/><circle cx="19" cy="18" r="2"/><path d="m11 7-5 9m7-9 5 9M7 18h10"/></svg>
                            @elseif (str_contains($category->name, 'كهرباء'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m13 2-3 8h6l-5 12 1-9H6l7-11Z"/></svg>
                            @elseif (str_contains($category->name, 'تكييف'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2v20M4 6l16 12M20 6 4 18m8-10 3-3m-3 3-3-3m3 10 3 3m-3-3-3 3"/></svg>
                            @elseif (str_contains($category->name, 'حسابات'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 9-9m-3 3 3 3m-6 0 3 3"/></svg>
                            @elseif (str_contains($category->name, 'سباكة'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 22s7-4.4 7-11a7 7 0 0 0-14 0c0 6.6 7 11 7 11Z"/><path d="M9 11a3 3 0 0 0 3 3"/></svg>
                            @elseif (str_contains($category->name, 'طابعات'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 9V3h12v6M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6zM17 12h1"/></svg>
                            @elseif (str_contains($category->name, 'أخرى'))
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                            @endif
                        </span>
                        <span class="block truncate text-sm font-semibold text-ink group-hover:text-brand">{{ $category->name }}</span>
                    </a>
                @empty
                    <a href="{{ route('tickets.create') }}" class="col-span-2 rounded-xl border border-dashed border-line bg-white p-5 text-center text-sm text-muted sm:col-span-3 lg:col-span-6">ابدأ بإنشاء طلب جديد</a>
                @endforelse
            </div>
        </section>

        <div class="mb-6 flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
            <span>تقدر تتابع حالة طلباتك وآخر التحديثات من الجدول بالأسفل.</span>
        </div>
        @endif

        @if ($role === 'technician')
            <nav class="mb-4 flex flex-wrap gap-2" aria-label="تصفية مهامي">
                @foreach ([['الكل', null], ['معيّنة', 'assigned'], ['قيد المعالجة', 'in_progress'], ['مؤجلة', 'on_hold']] as [$label, $status])
                    <a href="{{ route('tickets.index', $status ? ['status' => $status] : []) }}" class="rounded-full border px-4 py-2 text-sm {{ request('status') === $status ? 'border-brand bg-brand text-white' : 'border-line bg-white text-muted hover:border-brand hover:text-brand' }}">{{ $label }}</a>
                @endforeach
            </nav>
        @endif

        <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-bold">{{ $role === 'employee' ? 'طلباتك' : 'التذاكر' }}</h2>
                <a href="{{ route('tickets.index') }}" class="text-sm text-brand hover:underline">عرض الكل</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-[760px] w-full text-right text-sm">
                    <thead class="bg-slate-50 text-xs text-muted">
                        <tr>
                            <th class="px-5 py-4 font-medium">الرقم</th>
                            <th class="px-5 py-4 font-medium">العنوان</th>
                            <th class="px-5 py-4 font-medium">الأولوية</th>
                            <th class="px-5 py-4 font-medium">الحالة</th>
                            <th class="px-5 py-4 font-medium">الفني</th>
                            <th class="px-5 py-4 font-medium">آخر تحديث</th>
                            @if ($role === 'team_lead')<th class="px-5 py-4 font-medium">الإجراء</th>@endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($latestTickets as $ticket)
                            @php($status = $ticket->status->value)
                            @php($priority = $ticket->priority->value)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-4 text-muted">#{{ $ticket->id }}</td>
                                <td class="px-5 py-4"><a href="{{ route('tickets.show', $ticket) }}" class="font-semibold text-ink hover:text-brand">{{ $ticket->title }}</a></td>
                                <td class="whitespace-nowrap px-5 py-4"><span class="{{ $priorityColors[$priority] ?? 'text-muted' }}">▮▮▮</span><span class="mr-2">{{ $priorityLabels[$priority] ?? $priority }}</span></td>
                                <td class="whitespace-nowrap px-5 py-4"><span class="ml-2 inline-block h-2.5 w-2.5 rounded-full {{ $statusColors[$status] ?? 'bg-slate-400' }}"></span>{{ $statusLabels[$status] ?? $status }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $ticket->assignee?->name ?? 'في انتظار التعيين' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $ticket->updated_at?->locale('ar')->diffForHumans() }}</td>
                                @if ($role === 'team_lead')
                                    <td class="whitespace-nowrap px-5 py-4"><a href="{{ route('tickets.show', $ticket) }}" class="font-semibold text-brand hover:underline">{{ $ticket->assignee ? 'التفاصيل' : 'تعيين فني' }}</a></td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ $role === 'team_lead' ? 7 : 6 }}" class="px-5 py-12 text-center text-muted">مفيش تذاكر للعرض حاليًا.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</x-app-layout>
