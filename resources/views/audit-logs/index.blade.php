<x-app-layout>
    @php($actionLabels = [
        'ticket.created' => 'إنشاء تذكرة',
        'ticket.updated' => 'تعديل تذكرة',
        'ticket.assigned' => 'تعيين فني',
        'ticket.status_changed' => 'تغيير حالة',
        'ticket.priority_changed' => 'تغيير أولوية',
        'user.created' => 'إنشاء مستخدم',
        'user.updated' => 'تعديل مستخدم',
        'department.created' => 'إنشاء قسم',
        'department.updated' => 'تعديل قسم',
        'category.created' => 'إنشاء تصنيف',
        'category.updated' => 'تعديل تصنيف',
        'comment.created' => 'إضافة تعليق',
        'attachment.created' => 'إضافة مرفق',
    ])
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm text-muted">الإدارة</p>
                <h1 class="mt-1 text-xl font-bold">سجل التدقيق</h1>
            </div>
        </div>
    </x-slot>

    <form method="GET" action="{{ route('audit-logs.index') }}" class="mb-5 grid gap-3 rounded-2xl border border-line bg-white p-4 shadow-card sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
        <label for="month" class="text-sm font-medium">الشهر
            <select id="month" name="month" class="mt-2 block w-full rounded-xl border-line text-sm focus:border-brand focus:ring-brand">
                @foreach ($availableMonths as $month)
                    <option value="{{ $month->format('Y-m') }}" @selected($monthValue === $month->format('Y-m'))>{{ $month->locale('ar')->translatedFormat('F Y') }}</option>
                @endforeach
            </select>
        </label>
        <label for="action" class="text-sm font-medium">نوع الحركة
            <select id="action" name="action" class="mt-2 block w-full rounded-xl border-line text-sm focus:border-brand focus:ring-brand">
                <option value="">كل الحركات</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ $actionLabels[$action] ?? $action }}</option>
                @endforeach
            </select>
        </label>
        <label for="user_id" class="text-sm font-medium">المستخدم
            <select id="user_id" name="user_id" class="mt-2 block w-full rounded-xl border-line text-sm focus:border-brand focus:ring-brand">
                <option value="">كل المستخدمين</option>
                @foreach ($actors as $actor)
                    <option value="{{ $actor->id }}" @selected((string) request('user_id') === (string) $actor->id)>{{ $actor->name }}</option>
                @endforeach
            </select>
        </label>
        <button class="rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">تصفية</button>
        @error('month')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    </form>

    <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
        <div class="border-b border-line px-5 py-4">
            <h2 class="font-bold">آخر التغييرات المسجلة</h2>
            <p class="mt-1 text-sm text-muted">السجل للعرض فقط ولا يمكن تعديله أو حذفه.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-[850px] w-full text-right text-sm">
                <thead class="bg-page text-xs text-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">الوقت</th>
                        <th class="px-5 py-3 font-medium">المستخدم</th>
                        <th class="px-5 py-3 font-medium">العملية</th>
                        <th class="px-5 py-3 font-medium">العنصر</th>
                        <th class="px-5 py-3 font-medium">التفاصيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($logs as $log)
                        <tr class="align-top">
                            <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $log->created_at?->locale('ar')->translatedFormat('d M Y H:i') }}</td>
                            <td class="px-5 py-4">{{ $log->user?->name ?? 'النظام' }}</td>
                            <td class="px-5 py-4 font-medium">
                                @php
                                    [$entity, $verb] = array_pad(explode('.', $log->action, 2), 2, '');
                                    $entityLabel = ['ticket' => 'تذكرة', 'user' => 'مستخدم', 'department' => 'قسم', 'category' => 'تصنيف', 'comment' => 'تعليق', 'attachment' => 'مرفق'][$entity] ?? $entity;
                                    $verbLabel = [
                                        'created' => 'إنشاء',
                                        'updated' => 'تعديل',
                                        'assigned' => 'تعيين فني لـ',
                                        'status_changed' => 'تغيير حالة',
                                        'priority_changed' => 'تغيير أولوية',
                                        'deleted' => 'حذف',
                                    ][$verb] ?? $verb;
                                @endphp
                                {{ $actionLabels[$log->action] ?? trim($verbLabel.' '.$entityLabel) }}
                            </td>
                            <td class="px-5 py-4">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                            <td class="px-5 py-4">
                                <details>
                                    <summary class="cursor-pointer text-brand">عرض التغييرات</summary>
                                    <div class="mt-3 grid gap-3 lg:grid-cols-2">
                                        <div>
                                            <p class="mb-1 text-xs font-semibold text-muted">قبل</p>
                                            <pre class="max-w-sm overflow-auto rounded-lg bg-page p-3 text-xs">{{ json_encode($log->old_value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '—' }}</pre>
                                        </div>
                                        <div>
                                            <p class="mb-1 text-xs font-semibold text-muted">بعد</p>
                                            <pre class="max-w-sm overflow-auto rounded-lg bg-page p-3 text-xs">{{ json_encode($log->new_value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '—' }}</pre>
                                        </div>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-muted">مفيش أحداث مسجلة لحد دلوقتي.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-5">{{ $logs->links() }}</div>
</x-app-layout>
