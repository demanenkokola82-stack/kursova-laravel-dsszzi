@extends('layouts.admin')

@section('title', $item->title)

@section('admin')
<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <a href="{{ route('admin.items.index') }}" class="text-sm text-slate-500 hover:text-navy-700">&larr; До списку курсів</a>
        <h1 class="mt-1 text-2xl font-bold text-navy-900">{{ $item->title }}</h1>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-primary">Редагувати</a>
        <a href="{{ route('admin.items.applications', $item) }}" class="btn btn-outline">Заявки ({{ $item->applications_count }})</a>
        @if ($item->status !== 'draft')
            <a href="{{ route('items.show', $item) }}" class="btn btn-outline" target="_blank">Публічна сторінка</a>
        @endif
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="card overflow-hidden xl:col-span-2">
        <x-item-image :item="$item" class="aspect-[16/7]" />
        <div class="whitespace-pre-line p-6 text-slate-700">{{ $item->description }}</div>
    </div>
    <div class="space-y-4">
        <div class="card p-5">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex justify-between py-2"><dt class="text-slate-500">Статус</dt><dd><x-status-badge :status="$item->status" :label="$item->statusLabel()" /></dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Категорія</dt><dd>{{ $item->category->name }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Початок</dt><dd>{{ $item->starts_at->format('d.m.Y H:i') }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Завершення</dt><dd>{{ $item->ends_at->format('d.m.Y H:i') }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Місць</dt><dd>{{ $item->capacity }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Активних заявок</dt><dd>{{ $item->active_applications_count }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Вільних місць</dt><dd class="font-semibold">{{ $item->availableSeats() }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Автор</dt><dd>{{ $item->author->name }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Створено</dt><dd>{{ $item->created_at->format('d.m.Y H:i') }}</dd></div>
            </dl>
        </div>
        <div class="card p-5">
            <p class="mb-3 text-sm font-semibold text-navy-900">Статус публікації</p>
            <form method="POST" action="{{ route('admin.items.status', $item) }}" class="flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="input">
                    @foreach (\App\Models\Item::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($item->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary">OK</button>
            </form>
            <form method="POST" action="{{ route('admin.items.destroy', $item) }}" class="mt-4"
                  data-confirm="{{ $item->applications_count ? 'Курс має заявки і буде переведений до архіву. Продовжити?' : 'Видалити курс без можливості відновлення?' }}">
                @csrf @method('DELETE')
                <button class="btn btn-danger w-full">{{ $item->applications_count ? 'Видалити (перевести в архів)' : 'Видалити курс' }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
