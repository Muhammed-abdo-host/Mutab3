<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">إدارة المستخدمين</h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-7xl space-y-5 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded bg-green-100 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">المستخدمون</h1>

            <a href="{{ route('admin.users.create') }}"
               class="rounded bg-blue-700 px-4 py-2 text-white">
                إضافة مستخدم
            </a>
        </div>

        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-right">
                <thead class="bg-gray-50">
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
                        <tr>
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->role->value }}</td>
                            <td class="px-4 py-3">{{ $user->department?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                {{ $user->is_active ? 'نشط' : 'معطّل' }}
                            </td>
                            <td class="px-4 py-3">
                                <a class="text-blue-700 underline"
                                   href="{{ route('admin.users.edit', $user) }}">
                                    تعديل
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                مفيش مستخدمين.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-app-layout>
