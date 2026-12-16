<x-app-layout>
    @php($roleLabels = ['employee' => 'موظف', 'technician' => 'فني', 'team_lead' => 'رئيس قسم', 'admin' => 'أدمن', 'management' => 'إدارة'])
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-ink">إدارة المستخدمين</h2>
    </x-slot>

    <div dir="rtl" class="space-y-5">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.users.create') }}"
               class="rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-dark">
                إضافة مستخدم
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
            <div class="overflow-x-auto">
            <table class="min-w-[760px] w-full divide-y divide-gray-200 text-right">
                <thead class="bg-page text-muted">
                    <tr>
                        <th class="px-4 py-3">الاسم</th>
                        <th class="px-4 py-3">البريد الإلكتروني</th>
                        <th class="px-4 py-3">الدور</th>
                        <th class="px-4 py-3">القسم</th>
                        <th class="px-4 py-3">الحالة</th>
                        <th class="px-4 py-3">إجراء</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-page/70">
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $roleLabels[$user->role->value] ?? $user->role->value }}</td>
                            <td class="px-4 py-3">{{ $user->department?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $user->is_active ? 'نشط' : 'معطّل' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @can('update', $user)
                                    <a class="font-medium text-brand hover:underline" href="{{ route('admin.users.edit', $user) }}">تعديل</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-muted">
                                مفيش مستخدمين.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

        {{ $users->links() }}
    </div>
</x-app-layout>
