<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">إعدادات الحساب</h1></x-slot>

    <div class="mx-auto max-w-3xl space-y-6">
        @if (session('status') === 'profile-updated')
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">تم تحديث بيانات الحساب.</div>
        @endif

        <section class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-7">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-7">
            @include('profile.partials.update-password-form')
        </section>
    </div>
</x-app-layout>
