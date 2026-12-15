<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            تفاصيل التذكرة
        </h2>
    </x-slot>

    <div dir="rtl" class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded bg-green-100 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded bg-red-100 p-3 text-red-800">
                راجع البيانات المدخلة وحاول تاني.
            </div>
        @endif

        <section class="space-y-3 rounded bg-white p-6 shadow">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h1 class="text-2xl font-bold">{{ $ticket->title }}</h1>

                @can('update', $ticket)
                    <a href="{{ route('tickets.edit', $ticket) }}"
                       class="rounded bg-gray-200 px-4 py-2">
                        تعديل
                    </a>
                @endcan
            </div>

            <p class="whitespace-pre-line">{{ $ticket->description }}</p>

            <dl class="grid gap-3 sm:grid-cols-2">
                <div>
                    <dt class="font-semibold">الحالة</dt>
                    <dd>{{ [
                        'open' => 'مفتوحة',
                        'assigned' => 'مُعيّنة',
                        'in_progress' => 'قيد المعالجة',
                        'on_hold' => 'مؤجلة',
                        'closed' => 'مقفولة',
                    ][$ticket->status->value] }}</dd>
                </div>

                <div>
                    <dt class="font-semibold">الأولوية</dt>
                    <dd>{{ [
                        'urgent' => 'عاجل',
                        'normal' => 'عادي',
                        'low' => 'منخفض',
                    ][$ticket->priority->value] }}</dd>
                </div>

                <div>
                    <dt class="font-semibold">القسم</dt>
                    <dd>{{ $ticket->department->name }}</dd>
                </div>

                <div>
                    <dt class="font-semibold">التصنيف</dt>
                    <dd>{{ $ticket->category->name }}</dd>
                </div>

                <div>
                    <dt class="font-semibold">مقدم الطلب</dt>
                    <dd>{{ $ticket->requester->name }}</dd>
                </div>

                <div>
                    <dt class="font-semibold">الفني المعيّن</dt>
                    <dd>{{ $ticket->assignee?->name ?? 'غير معيّن' }}</dd>
                </div>
            </dl>
        </section>

        @can('assign', $ticket)
            <section class="rounded bg-white p-6 shadow">
                <h2 class="mb-3 text-lg font-bold">تعيين أو إعادة تعيين الفني</h2>

                <form method="POST" action="{{ route('tickets.assign', $ticket) }}"
                      class="flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')

                    <div class="min-w-64">
                        <label for="assignee_id" class="mb-1 block">الفني</label>
                        <select id="assignee_id" name="assignee_id" required
                                class="w-full rounded border-gray-300">
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}"
                                    @selected($ticket->assignee_id === $technician->id)>
                                    {{ $technician->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="rounded bg-blue-700 px-4 py-2 text-white">
                        تعيين
                    </button>
                </form>
            </section>
        @endcan

        @can('changeStatus', $ticket)
            @php
                $statusOptions = match ($ticket->status) {
                    \App\Enums\Status::Assigned => [
                        \App\Enums\Status::InProgress,
                    ],
                    \App\Enums\Status::InProgress => [
                        \App\Enums\Status::OnHold,
                    ],
                    \App\Enums\Status::OnHold => [
                        \App\Enums\Status::InProgress,
                    ],
                    default => [],
                };

                if ($ticket->status === \App\Enums\Status::InProgress && auth()->user()->can('close', $ticket)) {
                    $statusOptions[] = \App\Enums\Status::Closed;
                }
            @endphp

            @if (count($statusOptions))
                <section class="rounded bg-white p-6 shadow">
                    <h2 class="mb-3 text-lg font-bold">تغيير الحالة</h2>

                    <form method="POST"
                          action="{{ route('tickets.status.update', $ticket) }}"
                          class="flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="mb-1 block">الحالة الجديدة</label>
                            <select id="status" name="status" required
                                    class="rounded border-gray-300">
                                @foreach ($statusOptions as $status)
                                    <option value="{{ $status->value }}">
                                        {{ [
                                            'in_progress' => 'قيد المعالجة',
                                            'on_hold' => 'مؤجلة',
                                            'closed' => 'مقفولة',
                                        ][$status->value] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button class="rounded bg-blue-700 px-4 py-2 text-white">
                            تحديث الحالة
                        </button>
                    </form>
                </section>
            @endif
        @endcan

        @can('changePriority', $ticket)
            <section class="rounded bg-white p-6 shadow">
                <h2 class="mb-3 text-lg font-bold">تغيير الأولوية</h2>

                <form method="POST"
                      action="{{ route('tickets.priority.update', $ticket) }}"
                      class="flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="priority" class="mb-1 block">الأولوية</label>
                        <select id="priority" name="priority" required
                                class="rounded border-gray-300">
                            @foreach (\App\Enums\Priority::cases() as $priority)
                                <option value="{{ $priority->value }}"
                                    @selected($ticket->priority === $priority)>
                                    {{ [
                                        'urgent' => 'عاجل',
                                        'normal' => 'عادي',
                                        'low' => 'منخفض',
                                    ][$priority->value] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="rounded bg-blue-700 px-4 py-2 text-white">
                        حفظ الأولوية
                    </button>
                </form>
            </section>
        @endcan

        <section class="rounded bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-bold">المرفقات</h2>

            <ul class="mb-4 list-inside list-disc space-y-2">
                @forelse ($ticket->attachments as $attachment)
                    <li>
                        <a class="text-blue-700 underline"
                           href="{{ route('tickets.attachments.download', [$ticket, $attachment]) }}">
                            {{ $attachment->original_name }}
                        </a>
                    </li>
                @empty
                    <li class="list-none text-gray-500">لا توجد مرفقات.</li>
                @endforelse
            </ul>

            @can('create', [\App\Models\Attachment::class, $ticket])
                <form method="POST"
                      action="{{ route('tickets.attachments.store', $ticket) }}"
                      enctype="multipart/form-data"
                      class="space-y-3">
                    @csrf

                    <div>
                        <label for="attachment" class="mb-1 block">إضافة صورة</label>
                        <input id="attachment" name="attachment" type="file"
                               accept="image/jpeg,image/png,image/webp" required>
                        @error('attachment')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="rounded bg-gray-800 px-4 py-2 text-white">
                        رفع المرفق
                    </button>
                </form>
            @endcan
        </section>

        <section class="space-y-4 rounded bg-white p-6 shadow">
            <h2 class="text-lg font-bold">التعليقات</h2>

            <div class="space-y-3">
                @forelse ($ticket->comments as $comment)
                    <article class="rounded border p-3">
                        <div class="mb-2 flex justify-between gap-3 text-sm text-gray-600">
                            <span>{{ $comment->user->name }}</span>
                            <time>{{ $comment->created_at->format('Y-m-d H:i') }}</time>
                        </div>
                        <p class="whitespace-pre-line">{{ $comment->body }}</p>
                    </article>
                @empty
                    <p class="text-gray-500">لا توجد تعليقات حتى الآن.</p>
                @endforelse
            </div>

            @can('create', [\App\Models\Comment::class, $ticket])
                <form method="POST"
                      action="{{ route('tickets.comments.store', $ticket) }}"
                      class="space-y-3">
                    @csrf

                    <div>
                        <label for="body" class="mb-1 block">اكتب تعليقًا</label>
                        <textarea id="body" name="body" rows="4" required
                                  class="w-full rounded border-gray-300">{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="rounded bg-blue-700 px-4 py-2 text-white">
                        إضافة التعليق
                    </button>
                </form>
            @endcan
        </section>
    </div>
</x-app-layout>
