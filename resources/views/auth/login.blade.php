<x-guest-layout>
    <main dir="rtl" class="grid min-h-screen bg-page lg:grid-cols-2">
        <section class="order-2 flex min-h-[68vh] items-center justify-center px-6 py-12 lg:order-1 lg:min-h-screen lg:px-14">
            <div class="w-full max-w-md">
                <header class="mb-10 text-right">
                    <h1 class="text-3xl font-bold text-ink">تسجيل الدخول</h1>
                    <p class="mt-2 text-base text-muted">ادخل بحساب الشركة</p>
                </header>

                <x-auth-session-status class="mb-5" :status="session('status')" />
                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-ink">البريد الإلكتروني</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@company.com" dir="ltr" class="w-full rounded-xl border border-line bg-white px-4 py-3 text-left text-ink placeholder:text-muted focus:border-brand focus:ring-brand">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-ink">كلمة المرور</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-line bg-white px-4 py-3 text-ink focus:border-brand focus:ring-brand">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-brand px-5 py-3 font-semibold text-white transition hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2">تسجيل الدخول</button>
                </form>
            </div>
        </section>

        <section class="order-1 flex min-h-[32vh] items-center justify-center bg-brand-dark px-8 py-10 text-white lg:order-2 lg:min-h-screen lg:px-14">
            <div class="w-full max-w-xl text-center lg:text-right">
                <a href="{{ route('login') }}" class="mb-6 inline-flex items-center gap-3 text-xl font-bold">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand text-base">م</span>
                    <span>متابع</span>
                </a>
                <h2 class="text-2xl font-bold leading-relaxed sm:text-3xl">كل طلبات الصيانة والدعم في مكان واحد</h2>
                <p class="mt-3 text-sm leading-7 text-white/70">سجّل طلبك، تابع حالته، واعرف مين شغال عليه. من غير إيميلات ولا رسايل متفرقة.</p>
            </div>
        </section>
    </main>
</x-guest-layout>
