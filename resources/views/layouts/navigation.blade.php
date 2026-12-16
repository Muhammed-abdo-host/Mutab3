@php($role = auth()->user()->role->value)
@if ($role === 'employee')
    <nav dir="rtl" class="border-b border-line bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-7">
            <div class="flex items-center gap-7">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-bold text-ink"><span class="grid h-8 w-8 place-items-center rounded-lg bg-brand text-sm text-white">م</span>متابع</a>
                <div class="hidden items-center gap-6 sm:flex">
                    <a href="{{ route('tickets.index') }}" class="text-sm font-medium {{ request()->routeIs('tickets.index') ? 'text-brand' : 'text-muted hover:text-brand' }}">تذاكري</a>
                    @can('create', \App\Models\Ticket::class)
                        <a href="{{ route('tickets.create') }}" class="text-sm font-medium {{ request()->routeIs('tickets.create') ? 'text-brand' : 'text-muted hover:text-brand' }}">تذكرة جديدة</a>
                    @endcan
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('profile.edit') }}" class="text-muted">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="text-muted hover:text-brand">خروج</button>
                </form>
            </div>
        </div>
        <div class="flex gap-5 border-t border-line px-4 py-3 sm:hidden">
            <a href="{{ route('tickets.index') }}" class="text-sm text-muted">تذاكري</a>
            @can('create', \App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="text-sm text-muted">تذكرة جديدة</a>
            @endcan
        </div>
    </nav>
@else
    <aside dir="rtl" class="fixed inset-y-0 right-0 z-30 hidden w-52 flex-col border-l border-line bg-white lg:flex">
        <a href="{{ route('dashboard') }}" class="flex h-[66px] items-center gap-2 border-b border-line px-5">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand text-sm font-bold text-white">م</span>
            <span class="text-lg font-bold text-ink">متابع</span>
        </a>
        <div class="px-5 pb-2 pt-5 text-xs font-medium text-muted">{{ ['employee' => 'الموظف', 'technician' => 'الفني', 'team_lead' => 'مشرف القسم', 'admin' => 'الأدمن', 'management' => 'الإدارة العليا'][$role] ?? '' }}</div>
        <nav class="flex-1 space-y-1 px-3 py-2 text-sm">
            <a href="{{ route('dashboard') }}" class="block rounded-xl px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-brand-light font-semibold text-brand-dark' : 'text-muted hover:bg-page' }}">لوحة التحكم</a>
            @can('viewAny', \App\Models\Ticket::class)
                <a href="{{ route('tickets.index') }}" class="block rounded-xl px-4 py-3 {{ request()->routeIs('tickets.*') ? 'bg-brand-light font-semibold text-brand-dark' : 'text-muted hover:bg-page' }}">التذاكر</a>
            @endcan
            @can('create', \App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="block rounded-xl px-4 py-3 text-muted hover:bg-page">تذكرة جديدة</a>
            @endcan
            @if ($role === 'team_lead' && \Illuminate\Support\Facades\Route::has('reports.team'))
                <a href="{{ route('reports.team') }}" class="block rounded-xl px-4 py-3 {{ request()->routeIs('reports.team') ? 'bg-brand-light font-semibold text-brand-dark' : 'text-muted hover:bg-page' }}">تقرير القسم</a>
            @endif
            @if (in_array($role, ['admin', 'management'], true) && \Illuminate\Support\Facades\Route::has('reports.monthly'))
                <a href="{{ route('reports.monthly') }}" class="block rounded-xl px-4 py-3 {{ request()->routeIs('reports.monthly') ? 'bg-brand-light font-semibold text-brand-dark' : 'text-muted hover:bg-page' }}">التقرير الشهري</a>
            @endif
            @can('viewAny', \App\Models\User::class)
                <div class="px-4 pb-1 pt-5 text-xs font-semibold text-muted">الإدارة</div>
                <a href="{{ route('admin.users.index') }}" class="block rounded-xl px-4 py-3 text-muted hover:bg-page">المستخدمون</a>
                <a href="{{ route('admin.categories.index') }}" class="block rounded-xl px-4 py-3 {{ request()->routeIs('admin.categories.*', 'admin.departments.*') ? 'bg-brand-light font-semibold text-brand-dark' : 'text-muted hover:bg-page' }}">الأقسام والتصنيفات</a>
                @if (\Illuminate\Support\Facades\Route::has('audit-logs.index'))
                    <a href="{{ route('audit-logs.index') }}" class="block rounded-xl px-4 py-3 text-muted hover:bg-page">سجل التدقيق</a>
                @endif
            @endcan
        </nav>
        <div class="border-t border-line p-3">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="flex w-full items-center justify-between rounded-lg px-3 py-3 text-sm text-muted hover:bg-page hover:text-brand"><span>تسجيل الخروج</span><span aria-hidden="true">↪</span></button>
            </form>
        </div>
    </aside>
    <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-line bg-white px-4 lg:hidden">
        <a href="{{ route('dashboard') }}" class="font-bold text-brand-dark">متابع</a>
        <span class="text-sm text-muted">{{ auth()->user()->name }}</span>
    </header>
@endif
