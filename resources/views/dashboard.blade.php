<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            لوحة التحكم
        </h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if ($managementDashboard)
            <section class="rounded bg-white p-6 shadow">
                <h1 class="text-2xl font-bold">مرحبًا، {{ auth()->user()->name }}</h1>
                <p class="mt-3 text-gray-700">
                    التقارير الشهرية هتكون متاحة في النسخة الثانية.
                </p>
            </section>
        @else
            @php
                $statusLabels = [
                    'open' => 'مفتوحة',
                    'assigned' => 'مُعيّنة',
                    'in_progress' => 'قيد المعالجة',
                    'on_hold' => 'مؤجلة',
                    'closed' => 'مقفولة',
                ];

                $roleLabels = [
                    'employee' => 'الموظف',
                    'technician' => 'الفني',
                    'team_lead' => 'رئيس القسم',
                    'admin' => 'الأدمن',
                ];
            @endphp

            <section class="rounded bg-white p-6 shadow">
                <h1 class="text-2xl font-bold">
                    أهلًا {{ auth()->user()->name }}
                </h1>
                <p class="mt-2 text-gray-600">
                    {{ $roleLabels[auth()->user()->role->value] ?? '' }}
                </p>
            </section>

            <section>
                <h2 class="mb-3 text-lg font-bold">ملخص التذاكر</h2>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($statusCases as $status)
                        <article class="rounded bg-white p-5 shadow">
                            <p class="text-gray-600">
                                {{ $statusLabels[$status->value] }}
                            </p>
                            <p class="mt-2 text-3xl font-bold">
                                {{ $statusCounts[$status->value] ?? 0 }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="overflow-x-auto rounded bg-white shadow">
                <div class="flex items-center justify-between p-4">
                    <h2 class="text-lg font-bold">أحدث التذاكر</h2>

                    <a href="{{ route('tickets.index') }}"
                       class="text-blue-700 underline">
                        كل التذاكر
                    </a>
                </div>

                <table class="min-w-full divide-y divide-gray-200 text-right">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">العنوان</th>
                            <th class="px-4 py-3">الحالة</th>
                            <th class="px-4 py-3">القسم</th>
                            <th class="px-4 py-3">الفني</th>
                            <th class="px-4 py-3">التفاصيل</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($latestTickets as $ticket)
                            <tr>
                                <td class="px-4 py-3">{{ $ticket->title }}</td>
                                <td class="px-4 py-3">
                                    {{ $statusLabels[$ticket->status->value] }}
                                </td>
                                <td class="px-4 py-3">{{ $ticket->department->name }}</td>
                                <td class="px-4 py-3">
                                    {{ $ticket->assignee?->name ?? 'غير معيّنة' }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       class="text-blue-700 underline">
                                        عرض
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    مفيش تذاكر للعرض.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @endif
    </div>
</x-app-layout>
