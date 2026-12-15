<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">إضافة قسم</h2></x-slot>

    <div dir="rtl" class="mx-auto max-w-2xl px-4 py-6">
        <form method="POST" action="{{ route('admin.departments.store') }}"
              class="space-y-4 rounded bg-white p-6 shadow">
            @csrf

            <div>
                <label for="name" class="mb-1 block">اسم القسم</label>
                <input id="name" name="name" value="{{ old('name') }}" required
                       class="w-full rounded border-gray-300">
                @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button class="rounded bg-blue-700 px-4 py-2 text-white">إنشاء</button>
            <a href="{{ route('admin.departments.index') }}" class="px-3">رجوع</a>
        </form>
    </div>
</x-app-layout>
