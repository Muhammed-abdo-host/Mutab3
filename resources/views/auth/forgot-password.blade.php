<x-guest-layout>
    <h1 class="mb-3 text-xl font-bold text-ink">استعادة كلمة المرور</h1>
    <div class="mb-6 text-sm leading-7 text-muted">
        اكتب بريدك الإلكتروني، وهنبعتلك رابط تعيّن منه كلمة مرور جديدة.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" class="block w-full text-left" dir="ltr" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                إرسال رابط الاستعادة
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
