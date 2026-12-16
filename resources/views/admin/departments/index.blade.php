<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-ink">إدارة الأقسام</h2>
    </x-slot>

    <div dir="rtl" class="space-y-5">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-emerald-800">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.departments.create') }}"
               class="rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-dark">إضافة قسم</a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
            <table class="min-w-full text-right">
                <thead class="bg-page text-muted">
                    <tr>
                        <th class="p-3">القسم</th>
                        <th class="p-3">النوع</th>
                        <th class="p-3">المستخدمون</th>
                        <th class="p-3">التصنيفات</th>
                        <th class="p-3">الحالة</th>
                        <th class="p-3">إجراء</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($departments as $department)
                        <tr class="transition hover:bg-page/70">
                            <td class="p-3">{{ $department->name }}</td>
                            <td class="p-3">{{ $department->is_general ? 'عام' : 'عادي' }}</td>
                            <td class="p-3">{{ $department->users_count }}</td>
                            <td class="p-3">{{ $department->categories_count }}</td>
                            <td class="p-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $department->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $department->is_active ? 'نشط' : 'معطّل' }}</span></td>
                            <td class="p-3">
                                <a class="font-medium text-brand hover:underline"
                                   href="{{ route('admin.departments.edit', $department) }}">تعديل</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-5 text-center">لا توجد أقسام.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $departments->links() }}
    </div>
</x-app-layout>
