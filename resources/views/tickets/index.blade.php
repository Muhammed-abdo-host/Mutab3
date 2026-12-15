<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            التذاكر
        </h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded bg-green-100 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">قائمة التذاكر</h1>

            @can('create', \App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}"
                   class="rounded bg-blue-700 px-4 py-2 text-white">
                    تذكرة جديدة
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('tickets.index') }}"
              class="flex flex-wrap items-end gap-4 rounded bg-white p-4 shadow">
            <div>
                <label for="status" class="mb-1 block">الحالة</label>
                <select id="status" name="status" class="rounded border-gray-300">
                    <option value="">كل الحالات</option>
                    @foreach (\App\Enums\Status::cases() as $status)
                        <option value="{{ $status->value }}"
                            @selected(request('status') === $status->value)>
                            {{ [
                                'open' => 'مفتوحة',
                                'assigned' => 'مُعيّنة',
                                'in_progress' => 'قيد المعالجة',
                                'on_hold' => 'مؤجلة',
                                'closed' => 'مقفولة',
                            ][$status->value] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="priority" class="mb-1 block">الأولوية</label>
                <select id="priority" name="priority" class="rounded border-gray-300">
                    <option value="">كل الأولويات</option>
                    @foreach (\App\Enums\Priority::cases() as $priority)
                        <option value="{{ $priority->value }}"
                            @selected(request('priority') === $priority->value)>
                            {{ [
                                'urgent' => 'عاجل',
                                'normal' => 'عادي',
                                'low' => 'منخفض',
                            ][$priority->value] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="rounded bg-gray-800 px-4 py-2 text-white">
                تطبيق الفلاتر
            </button>
        </form>

        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-right">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">العنوان</th>
                        <th class="px-4 py-3">الحالة</th>
                        <th class="px-4 py-3">الأولوية</th>
                        <th class="px-4 py-3">القسم</th>
                        <th class="px-4 py-3">الفني</th>
                        <th class="px-4 py-3">التفاصيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td class="px-4 py-3">{{ $ticket->title }}</td>
                            <td class="px-4 py-3">
                                {{ [
                                    'open' => 'مفتوحة',
                                    'assigned' => 'مُعيّنة',
                                    'in_progress' => 'قيد المعالجة',
                                    'on_hold' => 'مؤجلة',
                                    'closed' => 'مقفولة',
                                ][$ticket->status->value] }}
                            </td>
                            <td class="px-4 py-3">
                                {{ [
                                    'urgent' => 'عاجل',
                                    'normal' => 'عادي',
                                    'low' => 'منخفض',
                                ][$ticket->priority->value] }}
                            </td>
                            <td class="px-4 py-3">{{ $ticket->department->name }}</td>
                            <td class="px-4 py-3">{{ $ticket->assignee?->name ?? 'غير معيّنة' }}</td>
                            <td class="px-4 py-3">
                                <a class="text-blue-700 underline"
                                   href="{{ route('tickets.show', $ticket) }}">
                                    عرض
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                مفيش تذاكر للعرض.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $tickets->links() }}
    </div>
</x-app-layout>
