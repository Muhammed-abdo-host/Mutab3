<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>متابع</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    @if (request()->routeIs('login'))
        {{ $slot }}
    @else
        <main dir="rtl" class="flex min-h-screen items-center justify-center bg-page px-4 py-8">
            <div class="w-full max-w-md">
                <a href="/" class="mb-6 flex justify-center text-brand-dark">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand text-2xl font-bold text-white">
                        م
                    </span>
                </a>

                <section class="rounded-2xl border border-line bg-white p-6 shadow-card sm:p-8">
                    {{ $slot }}
                </section>
            </div>
        </main>
    @endif
</body>
</html>
