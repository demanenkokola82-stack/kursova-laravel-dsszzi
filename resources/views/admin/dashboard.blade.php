@extends('layouts.admin')

@section('title', 'Адмінпанель')

@section('admin')
<h1 class="text-2xl font-bold text-navy-900">Панель керування</h1>
<p class="text-slate-600">Вітаємо, {{ auth()->user()->name }}.</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Усього курсів', $counts['items'], 'text-navy-700'],
        ['Чернеток', $counts['drafts'], 'text-slate-600'],
        ['Військовослужбовців', $counts['users'], 'text-olive-700'],
        ['Активних заявок', $counts['active'], 'text-emerald-700'],
    ] as [$label, $value, $color])
        <div class="card p-5">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-extrabold {{ $color }}">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-3">
    <a href="{{ route('admin.items.create') }}" class="card p-5 transition hover:border-navy-300 hover:shadow-md">
        <p class="font-semibold text-navy-900">Створити курс</p><p class="text-sm text-slate-500">Додати новий навчальний потік</p>
    </a>
    <a href="{{ route('admin.items.index') }}" class="card p-5 transition hover:border-navy-300 hover:shadow-md">
        <p class="font-semibold text-navy-900">Керування курсами</p><p class="text-sm text-slate-500">Редагування, публікація, архів</p>
    </a>
    <a href="{{ route('admin.statistics') }}" class="card p-5 transition hover:border-navy-300 hover:shadow-md">
        <p class="font-semibold text-navy-900">Статистика</p><p class="text-sm text-slate-500">Показники роботи системи</p>
    </a>
</div>

<section class="card mt-6 overflow-hidden">
    <h2 class="border-b border-slate-200 px-5 py-4 font-semibold text-navy-900">Останні заявки</h2>
    <div class="overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Військовослужбовець</th><th>Курс</th><th>Дата</th><th>Статус</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($latestApplications as $a)
                <tr>
                    <td>{{ $a->user->name }}</td>
                    <td><a class="text-navy-700 hover:underline" href="{{ route('admin.items.applications', $a->item) }}">{{ $a->item->title }}</a></td>
                    <td class="whitespace-nowrap">{{ $a->created_at->format('d.m.Y H:i') }}</td>
                    <td><x-status-badge :status="$a->status" :label="$a->statusLabel()" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-slate-500">Заявок ще немає.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
