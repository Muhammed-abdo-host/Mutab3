<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            تعديل التذكرة
        </h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('tickets.update', $ticket) }}"
              class="space-y-5 rounded bg-white p-6 shadow">
            @csrf
            @method('PATCH')

            <div>
                <label for="title" class="mb-1 block">العنوان</label>
                <input id="title" name="title"
                       value="{{ old('title', $ticket->title) }}"
                       required maxlength="255"
                       class="w-full rounded border-gray-300">
                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="mb-1 block">وصف المشكلة</label>
                <textarea id="description" name="description" rows="6" required
                          class="w-full rounded border-gray-300">{{ old('description', $ticket->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="mb-1 block">التصنيف</label>
                <select id="category_id" name="category_id" required
                        class="w-full rounded border-gray-300">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) old('category_id', $ticket->category_id) === (string) $category->id)>
                            {{ $category->name }} — {{ $category->department->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button class="rounded bg-blue-700 px-4 py-2 text-white">
                    حفظ التعديلات
                </button>
                <a href="{{ route('tickets.show', $ticket) }}"
                   class="rounded bg-gray-200 px-4 py-2">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
