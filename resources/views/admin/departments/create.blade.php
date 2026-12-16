<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">إضافة قسم</h2></x-slot>

    <div dir="rtl" class="mx-auto max-w-2xl px-4 py-6">
        <form method="POST" action="{{ route('admin.departments.store') }}"
              class="space-y-5 rounded-2xl border border-line bg-white p-6 shadow-card">
            @csrf

            <div>
                <label for="name" class="mb-1 block">اسم القسم</label>
                <input id="name" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button class="rounded-xl bg-brand px-4 py-2 text-white hover:bg-brand-dark">إنشاء</button>
            <a href="{{ route('admin.departments.index') }}" class="rounded-xl border border-line px-4 py-2">رجوع</a>
        </form>
    </div>
</x-app-layout>
