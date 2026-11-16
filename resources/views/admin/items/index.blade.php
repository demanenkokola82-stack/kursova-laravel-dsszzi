@extends('layouts.admin')

@section('title', 'Курси — адмінпанель')

@section('admin')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-navy-900">Курси</h1>
    <a href="{{ route('admin.items.create') }}" class="btn btn-primary">+ Створити курс</a>
</div>

<div class="mt-4 flex flex-wrap gap-2 text-sm">
    <a href="{{ route('admin.items.index') }}" class="badge px-3 py-1 {{ $status === '' ? 'bg-navy-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">Усі</a>
    @foreach (\App\Models\Item::STATUSES as $key => $label)
        <a href="{{ route('admin.items.index', ['status' => $key]) }}" class="badge px-3 py-1 {{ $status === $key ? 'bg-navy-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="card mt-4 overflow-x-auto">
    <table class="table-base">
        <thead>
        <tr><th>#</th><th>Назва</th><th>Категорія</th><th>Початок</th><th>Заявки / місця</th><th>Статус</th><th class="text-right">Дії</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($items as $item)
            <tr>
                <td class="text-slate-400">{{ $item->id }}</td>
                <td class="min-w-56"><a href="{{ route('admin.items.show', $item) }}" class="font-medium text-navy-700 hover:underline">{{ $item->title }}</a></td>
                <td class="whitespace-nowrap">{{ $item->category->name }}</td>
                <td class="whitespace-nowrap">{{ $item->starts_at->format('d.m.Y') }}</td>
                <td class="whitespace-nowrap">
                    <a href="{{ route('admin.items.applications', $item) }}" class="hover:underline">{{ $item->active_applications_count }} / {{ $item->capacity }}</a>
                </td>
                <td><x-status-badge :status="$item->status" :label="$item->statusLabel()" /></td>
                <td>
                    <div class="flex justify-end gap-1 whitespace-nowrap">
                        @if ($item->status !== 'published')
                            <form method="POST" action="{{ route('admin.items.status', $item) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="published">
                                <button class="btn btn-sm bg-emerald-600 text-white hover:bg-emerald-700">Опублікувати</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.items.status', $item) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="archived">
                                <button class="btn btn-sm btn-outline">В архів</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-sm btn-outline">Редагувати</a>
                        <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
                              data-confirm="{{ $item->applications_count ? 'Курс має заявки і буде переведений до архіву. Продовжити?' : 'Видалити курс «'.$item->title.'» без можливості відновлення?' }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Видалити</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="py-8 text-center text-slate-500">Курсів не знайдено.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
