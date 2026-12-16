<x-app-layout>
    @php
        $statusLabels = ['open' => 'مفتوحة', 'assigned' => 'مُعيّنة', 'in_progress' => 'قيد المعالجة', 'on_hold' => 'مؤجلة', 'closed' => 'مغلقة'];
        $priorityLabels = ['urgent' => 'حرجة', 'normal' => 'عادية', 'low' => 'منخفضة'];
        $currentStatus = $ticket->status->value;
        $workflowSteps = [
            ['value' => 'open', 'label' => 'مفتوحة'],
            ['value' => 'assigned', 'label' => 'مُعيّنة'],
            ['value' => 'in_progress', 'label' => 'قيد المعالجة'],
            ['value' => 'closed', 'label' => 'مغلقة'],
        ];
        $currentStep = match ($currentStatus) {
            'open' => 0,
            'assigned' => 1,
            'in_progress', 'on_hold' => 2,
            'closed' => 3,
        };
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm text-muted"><a href="{{ route('tickets.index') }}" class="hover:text-brand">التذاكر</a> / #{{ $ticket->id }}</p>
                <h1 class="mt-2 text-xl font-bold">{{ $ticket->title }}</h1>
            </div>
            @can('update', $ticket)
                <a class="rounded-xl border border-line bg-white px-4 py-2 hover:border-brand" href="{{ route('tickets.edit', $ticket) }}">تعديل الطلب</a>
            @endcan
        </div>
    </x-slot>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="mb-5 rounded-2xl border border-line bg-white px-5 py-5 shadow-card sm:px-7" aria-label="مراحل التذكرة">
        <div class="flex items-center">
            @foreach ($workflowSteps as $index => $step)
                <div class="flex min-w-0 flex-1 items-center {{ $loop->last ? 'flex-none' : '' }}">
                    <div class="flex min-w-0 flex-col items-center gap-2 text-center">
                        <span class="grid h-8 w-8 place-items-center rounded-full text-xs font-bold {{ $index <= $currentStep ? 'bg-brand text-white' : 'bg-page text-muted' }}">{{ $index + 1 }}</span>
                        <span class="whitespace-nowrap text-[11px] sm:text-xs {{ $index === $currentStep ? 'font-bold text-brand-dark' : 'text-muted' }}">{{ $step['label'] }}</span>
                    </div>
                    @unless ($loop->last)
                        <span class="mx-2 mb-5 h-0.5 flex-1 {{ $index < $currentStep ? 'bg-brand' : 'bg-line' }}"></span>
                    @endunless
                </div>
            @endforeach
        </div>
        @if ($currentStatus === 'on_hold')
            <p class="mt-4 text-center text-xs font-medium text-amber-700">التذكرة مؤجلة، ويمكن للفني استئناف المعالجة.</p>
        @endif
    </section>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        <section class="space-y-5">
            <article class="rounded-2xl border border-line bg-white p-6 shadow-card">
                <div class="mb-5 flex flex-wrap gap-2">
                    <span class="rounded-full bg-brand-light px-3 py-1 text-sm text-brand-dark">{{ $statusLabels[$currentStatus] }}</span>
                    <span class="rounded-full bg-page px-3 py-1 text-sm">{{ $priorityLabels[$ticket->priority->value] }}</span>
                </div>
                <p class="whitespace-pre-line leading-8">{{ $ticket->description }}</p>
                @if ($ticket->closing_note)
                    <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <h2 class="text-sm font-bold text-emerald-900">ملاحظة الإغلاق</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-emerald-900">{{ $ticket->closing_note }}</p>
                    </div>
                @endif
                <div class="mt-5 border-t border-line pt-4 text-sm text-muted">{{ $ticket->created_at->locale('ar')->translatedFormat('d M Y H:i') }} · {{ $ticket->requester->name }}</div>
            </article>

            <article class="rounded-2xl border border-line bg-white p-6 shadow-card">
                <h2 class="mb-4 font-bold">المرفقات</h2>
                <div class="flex flex-wrap gap-3">
                    @forelse ($ticket->attachments as $attachment)
                        <a class="rounded-lg bg-page px-3 py-2 text-sm text-brand hover:underline" href="{{ route('tickets.attachments.download', [$ticket, $attachment]) }}">{{ $attachment->original_name }}</a>
                    @empty
                        <p class="text-sm text-muted">لا توجد مرفقات.</p>
                    @endforelse
                </div>
                @can('create', [\App\Models\Attachment::class, $ticket])
                    <form class="mt-5 flex flex-wrap items-center gap-3" method="POST" action="{{ route('tickets.attachments.store', $ticket) }}" enctype="multipart/form-data">
                        @csrf
                        <input name="attachment" type="file" accept="image/jpeg,image/png,image/webp" required class="max-w-full text-sm">
                        <button class="rounded-lg bg-brand px-4 py-2 text-sm text-white hover:bg-brand-dark">رفع صورة</button>
                    </form>
                    <p class="mt-2 text-xs text-muted">الصور فقط، بحد أقصى 5MB.</p>
                @endcan
            </article>

            <article class="rounded-2xl border border-line bg-white p-6 shadow-card">
                <h2 class="mb-5 font-bold">التعليقات</h2>
                <div class="space-y-4">
                    @forelse ($ticket->comments as $comment)
                        <div class="rounded-xl bg-page p-4">
                            <div class="flex justify-between gap-3 text-sm"><strong>{{ $comment->user->name }}</strong><time class="text-muted">{{ $comment->created_at->locale('ar')->diffForHumans() }}</time></div>
                            <p class="mt-2 whitespace-pre-line text-sm leading-7">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-muted">لسه مفيش تعليقات.</p>
                    @endforelse
                </div>
                @can('create', [\App\Models\Comment::class, $ticket])
                    <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="mt-5">
                        @csrf
                        <label for="comment-body" class="mb-2 block text-sm font-semibold">إضافة تعليق</label>
                        <textarea id="comment-body" name="body" rows="3" required maxlength="5000" placeholder="اكتب تعليقك" class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">{{ old('body') }}</textarea>
                        <button class="mt-3 rounded-lg bg-brand px-4 py-2 text-white hover:bg-brand-dark">إرسال التعليق</button>
                    </form>
                @endcan
            </article>
        </section>

        <aside class="h-fit space-y-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <h2 class="font-bold">تفاصيل الطلب</h2>
            <dl class="space-y-4 text-sm">
                <div><dt class="text-muted">القسم</dt><dd class="mt-1 font-medium">{{ $ticket->department->name }}</dd></div>
                <div><dt class="text-muted">التصنيف</dt><dd class="mt-1 font-medium">{{ $ticket->category->name }}</dd></div>
                <div><dt class="text-muted">الفني</dt><dd class="mt-1 font-medium">{{ $ticket->assignee?->name ?? 'في انتظار التعيين' }}</dd></div>
            </dl>

            @can('assign', $ticket)
                <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="border-t border-line pt-4">
                    @csrf @method('PATCH')
                    <label for="assignee_id" class="mb-2 block text-sm font-semibold">تعيين لفني</label>
                    <select id="assignee_id" name="assignee_id" required class="w-full rounded-lg border-line">
                        @foreach ($technicians as $technician)
                            <option value="{{ $technician->id }}" @selected($ticket->assignee_id === $technician->id)>{{ $technician->name }}</option>
                        @endforeach
                    </select>
                    @if ($technicians->isEmpty())
                        <p class="mt-2 text-xs text-muted">لا يوجد فني نشط في قسم التذكرة.</p>
                    @else
                        <button class="mt-3 w-full rounded-lg bg-brand px-4 py-2 text-white hover:bg-brand-dark">تعيين الفني</button>
                    @endif
                </form>
            @endcan

            @can('changeStatus', $ticket)
                @if (in_array($currentStatus, ['assigned', 'in_progress', 'on_hold'], true))
                    <form method="POST" action="{{ route('tickets.status.update', $ticket) }}" class="border-t border-line pt-4">
                        @csrf @method('PATCH')
                        <label for="status" class="mb-2 block text-sm font-semibold">تحديث الحالة</label>
                        <select id="status" name="status" class="w-full rounded-lg border-line">
                            @if ($currentStatus === 'assigned')<option value="in_progress">قيد المعالجة</option>@endif
                            @if ($currentStatus === 'in_progress')
                                <option value="on_hold">تأجيل</option>
                                @can('close', $ticket)<option value="closed">إغلاق نهائي</option>@endcan
                            @endif
                            @if ($currentStatus === 'on_hold')<option value="in_progress">استكمال المعالجة</option>@endif
                        </select>
                        @can('close', $ticket)
                            <label for="closing_note" class="mb-2 mt-4 block text-sm font-semibold">ملاحظة الإغلاق (اختيارية)</label>
                            <textarea id="closing_note" name="closing_note" rows="3" maxlength="5000" class="w-full rounded-xl border-line focus:border-brand focus:ring-brand">{{ old('closing_note') }}</textarea>
                        @endcan
                        <button class="mt-3 w-full rounded-lg border border-line px-4 py-2 hover:border-brand">حفظ الحالة</button>
                    </form>
                @endif
            @endcan

            @can('changePriority', $ticket)
                <form method="POST" action="{{ route('tickets.priority.update', $ticket) }}" class="border-t border-line pt-4">
                    @csrf @method('PATCH')
                    <label for="priority" class="mb-2 block text-sm font-semibold">الأولوية</label>
                    <select id="priority" name="priority" class="w-full rounded-lg border-line">
                        @foreach (\App\Enums\Priority::cases() as $priority)
                            <option value="{{ $priority->value }}" @selected($ticket->priority === $priority)>{{ $priorityLabels[$priority->value] }}</option>
                        @endforeach
                    </select>
                    <button class="mt-3 w-full rounded-lg border border-line px-4 py-2 hover:border-brand">حفظ الأولوية</button>
                </form>
            @endcan
        </aside>
    </div>
</x-app-layout>
