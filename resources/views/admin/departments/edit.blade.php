<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">تعديل قسم</h2></x-slot>

    <div dir="rtl" class="mx-auto max-w-2xl px-4 py-6">
        <form method="POST"
              action="{{ route('admin.departments.update', $department) }}"
              class="space-y-5 rounded-2xl border border-line bg-white p-6 shadow-card">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1 block">اسم القسم</label>
                <input id="name" name="name"
                       value="{{ old('name', $department->name) }}" required
                       class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1"
                           @checked((bool) old('is_active', $department->is_active))
                           @disabled($department->is_general)>
                    <span>القسم نشط</span>
                </label>
                @if ($department->is_general)
                    <p class="text-sm text-muted">القسم العام لازم يفضل نشطًا.</p>
                @endif
                @error('is_active') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button class="rounded-xl bg-brand px-4 py-2 text-white hover:bg-brand-dark">حفظ</button>
            <a href="{{ route('admin.departments.index') }}" class="rounded-xl border border-line px-4 py-2">رجوع</a>
        </form>
    </div>
</x-app-layout>
