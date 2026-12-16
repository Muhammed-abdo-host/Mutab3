<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-ink">تعديل مستخدم</h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.users.update', $user) }}"
              class="space-y-5 rounded-2xl border border-line bg-white p-6 shadow-card">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="mb-1 block">الاسم</label>
                <input id="name" name="name"
                       value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block">البريد الإلكتروني</label>
                <input id="email" name="email" type="email"
                       value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="role" class="mb-1 block">الدور</label>
                <select id="role" name="role" required class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}"
                            @selected(old('role', $user->role->value) === $role->value)>
                            {{ ['employee' => 'موظف', 'technician' => 'فني', 'team_lead' => 'رئيس قسم', 'admin' => 'أدمن', 'management' => 'إدارة'][$role->value] ?? $role->value }}
                        </option>
                    @endforeach
                </select>
                @error('role') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="department_id" class="mb-1 block">القسم</label>
                <select id="department_id" name="department_id" required
                        class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected((string) old('department_id', $user->department_id) === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block">
                    كلمة مرور جديدة (سيبها فاضية لو مش هتغيّرها)
                </label>
                <input id="password" name="password" type="password"
                       class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
                @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block">تأكيد كلمة المرور الجديدة</label>
                <input id="password_confirmation" name="password_confirmation"
                       type="password" class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
            </div>

            <div>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1"
                           @checked((bool) old('is_active', $user->is_active))>
                    <span>المستخدم نشط</span>
                </label>
                @error('is_active') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button class="rounded-xl bg-brand px-4 py-2 text-white hover:bg-brand-dark">حفظ</button>
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-xl border border-line px-4 py-2">رجوع</a>
            </div>
        </form>
    </div>
</x-app-layout>
