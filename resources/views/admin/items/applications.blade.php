@extends('layouts.admin')

@section('title', 'Заявки на курс')

@section('admin')
<a href="{{ route('admin.items.show', $item) }}" class="text-sm text-slate-500 hover:text-navy-700">&larr; До курсу</a>
<h1 class="mt-1 text-2xl font-bold text-navy-900">Заявки на курс</h1>
<p class="text-slate-600">{{ $item->title }}</p>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-sm text-slate-500">Місткість</p><p class="text-2xl font-bold">{{ $item->capacity }}</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Активних заявок</p><p class="text-2xl font-bold text-emerald-700">{{ $item->active_applications_count }}</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Вільних місць</p><p class="text-2xl font-bold text-navy-700">{{ $item->availableSeats() }}</p></div>
</div>

<div class="card mt-4 overflow-x-auto">
    <table class="table-base">
        <thead><tr><th>№</th><th>Військовослужбовець</th><th>Електронна пошта</th><th>Дата подання</th><th>Оновлено</th><th>Статус</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($applications as $a)
            <tr>
                <td class="text-slate-400">{{ $loop->iteration }}</td>
                <td class="font-medium">{{ $a->user->name }}</td>
                <td>{{ $a->user->email }}</td>
                <td class="whitespace-nowrap">{{ $a->created_at->format('d.m.Y H:i') }}</td>
                <td class="whitespace-nowrap">{{ $a->updated_at->format('d.m.Y H:i') }}</td>
                <td><x-status-badge :status="$a->status" :label="$a->statusLabel()" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-slate-500">На цей курс ще не подано жодної заявки.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
