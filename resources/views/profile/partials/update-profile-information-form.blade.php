<section>
    <header>
        <h2 class="text-lg font-bold">البيانات الشخصية</h2>
        <p class="mt-1 text-sm text-muted">حدّث اسمك وبريدك الإلكتروني.</p>
    </header>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold">الاسم</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" dir="ltr" class="w-full rounded-xl border-line text-left focus:border-brand focus:ring-brand">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button class="rounded-xl bg-brand px-5 py-3 font-semibold text-white hover:bg-brand-dark">حفظ البيانات</button>
        </div>
    </form>
</section>
