<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">إدارة التصنيفات</h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-7xl space-y-5 px-4 py-6">
        @if (session('success'))
            <div class="rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">التصنيفات</h1>
            <a href="{{ route('admin.categories.create') }}"
               class="rounded bg-blue-700 px-4 py-2 text-white">إضافة تصنيف</a>
        </div>

        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full text-right">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">التصنيف</th>
                        <th class="p-3">القسم</th>
                        <th class="p-3">الحالة</th>
                        <th class="p-3">إجراء</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="p-3">{{ $category->name }}</td>
                            <td class="p-3">{{ $category->department->name }}</td>
                            <td class="p-3">{{ $category->is_active ? 'نشط' : 'معطّل' }}</td>
                            <td class="p-3">
                                <a class="text-blue-700 underline"
                                   href="{{ route('admin.categories.edit', $category) }}">تعديل</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-5 text-center">لا توجد تصنيفات.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </div>
</x-app-layout>
