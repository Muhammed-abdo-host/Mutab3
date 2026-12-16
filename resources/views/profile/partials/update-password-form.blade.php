<section>
    <header>
        <h2 class="text-lg font-bold">تغيير كلمة المرور</h2>
        <p class="mt-1 text-sm text-muted">استخدم كلمة مرور قوية ومختلفة عن كلمات المرور القديمة.</p>
    </header>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="update_password_current_password" class="mb-2 block text-sm font-semibold">كلمة المرور الحالية</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="mb-2 block text-sm font-semibold">كلمة المرور الجديدة</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password" required class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="mb-2 block text-sm font-semibold">تأكيد كلمة المرور الجديدة</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <button class="rounded-xl bg-brand px-5 py-3 font-semibold text-white hover:bg-brand-dark">تحديث كلمة المرور</button>
    </form>
</section>
