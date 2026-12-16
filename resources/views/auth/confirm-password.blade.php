<x-guest-layout>
    <div class="mb-6 text-sm leading-7 text-muted">
        دي صفحة آمنة. أكّد كلمة المرور عشان تكمّل.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" value="كلمة المرور" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>تأكيد</x-primary-button>
        </div>
    </form>
</x-guest-layout>
