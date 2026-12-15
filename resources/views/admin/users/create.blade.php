<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">إضافة مستخدم</h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.users.store') }}"
              class="space-y-4 rounded bg-white p-6 shadow">
            @csrf

            <div>
                <label for="name" class="mb-1 block">الاسم</label>
                <input id="name" name="name" value="{{ old('name') }}" required
                       class="w-full rounded border-gray-300">
                @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full rounded border-gray-300">
                @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="role" class="mb-1 block">الدور</label>
                <select id="role" name="role" required class="w-full rounded border-gray-300">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}"
                            @selected(old('role') === $role->value)>
                            {{ $role->value }}
                        </option>
                    @endforeach
                </select>
                @error('role') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="department_id" class="mb-1 block">القسم</label>
                <select id="department_id" name="department_id" required
                        class="w-full rounded border-gray-300">
                    <option value="">اختر قسمًا</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected((string) old('department_id') === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block">كلمة المرور</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded border-gray-300">
                @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block">تأكيد كلمة المرور</label>
                <input id="password_confirmation" name="password_confirmation"
                       type="password" required class="w-full rounded border-gray-300">
            </div>

            <div class="flex gap-3">
                <button class="rounded bg-blue-700 px-4 py-2 text-white">إنشاء</button>
                <a href="{{ route('admin.users.index') }}"
                   class="rounded bg-gray-200 px-4 py-2">رجوع</a>
            </div>
        </form>
    </div>
</x-app-layout>
