<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'متابع' }} | متابع</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page font-sans text-ink antialiased">
    @include('layouts.navigation')
    @php($currentRole = auth()->user()->role->value)
    <main @class(['min-h-screen min-w-0', 'lg:mr-52' => $currentRole !== 'employee'])>
        @if ($currentRole !== 'employee')
            <header class="sticky top-0 z-20 flex h-[66px] items-center justify-between gap-4 border-b border-line bg-white px-4 sm:px-7">
                @can('viewAny', \App\Models\Ticket::class)
                    <form method="GET" action="{{ route('tickets.index') }}" class="flex max-w-xl flex-1 items-center gap-3 rounded-xl border border-line bg-page px-3 py-2 text-muted">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input name="search" type="search" value="{{ request('search') }}" placeholder="ابحث برقم التذكرة أو العنوان" class="w-full border-0 bg-transparent p-0 text-sm text-ink placeholder:text-muted focus:ring-0">
                    </form>
                @else
                    <div class="flex-1"></div>
                @endcan
                <a href="{{ route('profile.edit') }}" class="flex shrink-0 items-center gap-2 text-sm font-semibold">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-brand text-xs text-white">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                </a>
            </header>
        @endif
        @isset($header)
            <header class="border-b border-line bg-white px-5 py-5 sm:px-8">
                <div class="mx-auto max-w-7xl">{{ $header }}</div>
            </header>
        @endisset
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-7 sm:py-8">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
