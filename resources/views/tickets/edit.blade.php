<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold">تعديل التذكرة</h1></x-slot>
    <form method="POST" action="{{ route('tickets.update',$ticket) }}" class="max-w-3xl space-y-5 rounded-2xl border border-line bg-white p-6 shadow-card">@csrf @method('PATCH')
        <div><label for="title" class="mb-2 block text-sm font-semibold">عنوان المشكلة</label><input id="title" name="title" value="{{ old('title',$ticket->title) }}" required class="w-full rounded-xl border-line"></div>
        <div><label for="category_id" class="mb-2 block text-sm font-semibold">التصنيف</label><select id="category_id" name="category_id" class="w-full rounded-xl border-line">@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id',$ticket->category_id)===(string)$category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div><label for="description" class="mb-2 block text-sm font-semibold">الوصف</label><textarea id="description" name="description" rows="7" required class="w-full rounded-xl border-line">{{ old('description',$ticket->description) }}</textarea></div>
        <div class="flex gap-3"><button class="rounded-xl bg-brand px-5 py-3 text-white">حفظ التعديلات</button><a class="rounded-xl border border-line px-5 py-3" href="{{ route('tickets.show',$ticket) }}">إلغاء</a></div>
    </form>
</x-app-layout>
