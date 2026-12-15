@php($editing = isset($category))

<form method="POST"
      action="{{ $editing
            ? route('admin.categories.update', $category)
            : route('admin.categories.store') }}"
      class="space-y-4 rounded bg-white p-6 shadow">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="mb-1 block">اسم التصنيف</label>
        <input id="name" name="name"
               value="{{ old('name', $category->name ?? '') }}" required
               class="w-full rounded border-gray-300">
        @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="department_id" class="mb-1 block">القسم</label>
        <select id="department_id" name="department_id" required
                class="w-full rounded border-gray-300">
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    @selected((string) old('department_id', $category->department_id ?? '') === (string) $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @if ($editing)
        <div>
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1"
                       @checked((bool) old('is_active', $category->is_active))>
                <span>التصنيف نشط</span>
            </label>
            @error('is_active') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @endif

    <button class="rounded bg-blue-700 px-4 py-2 text-white">
        {{ $editing ? 'حفظ' : 'إنشاء' }}
    </button>

    <a href="{{ route('admin.categories.index') }}" class="px-3">رجوع</a>
</form>
