@extends('layouts.admin')

@section('title', 'Статистика')

@section('admin')
<h1 class="text-2xl font-bold text-navy-900">Статистика</h1>
<p class="text-slate-600">Показники розраховуються на основі актуальних даних бази.</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    @foreach ([
        ['Усього курсів', $stats['items_total'], 'border-l-navy-500'],
        ['Опубліковано', $stats['items_published'], 'border-l-emerald-500'],
        ['Зареєстрованих користувачів', $stats['users_total'], 'border-l-olive-500'],
        ['Активних заявок', $stats['applications_active'], 'border-l-gold-500'],
        ['Скасованих заявок', $stats['applications_cancelled'], 'border-l-red-400'],
    ] as [$label, $value, $border])
        <div class="card border-l-4 p-5 {{ $border }}">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-extrabold text-navy-900" data-stat>{{ $value }}</p>
        </div>
    @endforeach
</div>

<section class="card mt-6 overflow-hidden">
    <h2 class="border-b border-slate-200 px-5 py-4 font-semibold text-navy-900">Топ-5 курсів за кількістю активних заявок</h2>
    <div class="overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>№</th><th>Курс</th><th>Категорія</th><th>Заявки / місця</th><th class="w-1/4">Заповненість</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @foreach ($topItems as $item)
                @php $p = $item->capacity ? round($item->active_applications_count / $item->capacity * 100) : 0; @endphp
                <tr>
                    <td class="font-bold text-slate-400">{{ $loop->iteration }}</td>
                    <td><a href="{{ route('admin.items.applications', $item) }}" class="font-medium text-navy-700 hover:underline">{{ $item->title }}</a></td>
                    <td class="whitespace-nowrap">{{ $item->category->name }}</td>
                    <td class="whitespace-nowrap">{{ $item->active_applications_count }} / {{ $item->capacity }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full rounded-full {{ $p >= 100 ? 'bg-red-500' : 'bg-navy-500' }}" style="width: {{ min(100, $p) }}%"></div>
                            </div>
                            <span class="w-10 text-right text-xs">{{ $p }}%</span>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>

<section class="card mt-6 overflow-hidden">
    <h2 class="border-b border-slate-200 px-5 py-4 font-semibold text-navy-900">Розподіл за напрямами підготовки</h2>
    <div class="overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Категорія</th><th>Курсів</th><th>Активних заявок</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @foreach ($byCategory as $c)
                <tr><td>{{ $c->name }}</td><td>{{ $c->items_count }}</td><td>{{ $c->active_count }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
