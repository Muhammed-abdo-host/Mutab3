<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold">الأقسام والتصنيفات</h1>
            <p class="mt-1 text-sm text-muted">كل تصنيف مرتبط بقسم، والتذكرة بتروح للقسم تلقائيًا.</p>
        </div>
    </x-slot>

    <div dir="rtl" class="space-y-5">
        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <div class="grid gap-4 xl:grid-cols-2">
            <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
                <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                    <h2 class="font-bold">الأقسام</h2>
                    <a href="{{ route('admin.departments.create') }}" class="rounded-lg border border-line px-3 py-2 text-xs font-semibold hover:border-brand hover:text-brand">إضافة قسم</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[420px] w-full text-right text-sm">
                        <thead class="bg-page text-xs text-muted"><tr><th class="px-4 py-3 font-medium">القسم</th><th class="px-4 py-3 font-medium">المستخدمون</th><th class="px-4 py-3 font-medium">إجراء</th></tr></thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($departments as $department)
                                <tr class="hover:bg-page/60">
                                    <td class="px-4 py-3">
                                        <span class="font-medium">{{ $department->name }}</span>
                                        @if ($department->is_general)<span class="mr-2 rounded-full bg-page px-2 py-1 text-[10px] text-muted">افتراضي</span>@endif
                                        @unless ($department->is_active)<span class="mr-2 rounded-full bg-slate-100 px-2 py-1 text-[10px] text-muted">معطّل</span>@endunless
                                    </td>
                                    <td class="px-4 py-3 tabular-nums">{{ number_format($department->users_count) }}</td>
                                    <td class="px-4 py-3">
                                        @if ($department->is_general)
                                            <span class="text-xs text-muted">لا يمكن حذفه</span>
                                        @else
                                            <a class="text-xs font-semibold text-brand hover:underline" href="{{ route('admin.departments.edit', $department) }}">تعديل</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-8 text-center text-muted">لا توجد أقسام.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
                <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                    <h2 class="font-bold">التصنيفات</h2>
                    <a href="{{ route('admin.categories.create') }}" class="rounded-lg border border-line px-3 py-2 text-xs font-semibold hover:border-brand hover:text-brand">إضافة تصنيف</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[420px] w-full text-right text-sm">
                        <thead class="bg-page text-xs text-muted"><tr><th class="px-4 py-3 font-medium">التصنيف</th><th class="px-4 py-3 font-medium">القسم</th><th class="px-4 py-3 font-medium">إجراء</th></tr></thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-page/60">
                                    <td class="px-4 py-3">
                                        <span class="font-medium">{{ $category->name }}</span>
                                        @unless ($category->is_active)<span class="mr-2 rounded-full bg-slate-100 px-2 py-1 text-[10px] text-muted">معطّل</span>@endunless
                                    </td>
                                    <td class="px-4 py-3 text-muted">{{ $category->department->name }}</td>
                                    <td class="px-4 py-3"><a class="text-xs font-semibold text-brand hover:underline" href="{{ route('admin.categories.edit', $category) }}">تعديل</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-8 text-center text-muted">لا توجد تصنيفات.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
