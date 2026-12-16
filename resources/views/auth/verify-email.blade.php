<x-guest-layout>
    <h1 class="mb-3 text-xl font-bold text-ink">تأكيد البريد الإلكتروني</h1>
    <div class="mb-4 text-sm leading-7 text-muted">
        افتح الرابط اللي اتبعت على بريدك الإلكتروني لتأكيد الحساب. لو الرسالة ما وصلتش، اطلب إرسالها مرة تانية.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            بعتنا رابط تأكيد جديد على بريدك الإلكتروني.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    إعادة إرسال رابط التأكيد
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                تسجيل الخروج
            </button>
        </form>
    </div>
</x-guest-layout>
