@extends('layouts.app')

@section('title', 'Каталог курсів')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-3xl font-bold text-navy-900">Каталог курсів</h1>
    <p class="mt-1 text-slate-600">Опубліковані курси підвищення кваліфікації. Скористайтеся пошуком і фільтрами.</p>

    <form method="GET" action="{{ route('items.index') }}" class="card mt-6 grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-4">
            <label for="q" class="label">Пошук за назвою</label>
            <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="Наприклад: кіберзахист">
        </div>
        <div class="lg:col-span-3">
            <label for="category" class="label">Категорія</label>
            <select id="category" name="category" class="input" data-autosubmit>
                <option value="">Усі категорії</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="date_from" class="label">Початок від</label>
            <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="input">
        </div>
        <div class="lg:col-span-2">
            <label for="date_to" class="label">Початок до</label>
            <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="input">
        </div>
        <div class="flex gap-2 sm:col-span-2 lg:col-span-1 lg:flex-col">
            <button class="btn btn-primary flex-1">Знайти</button>
            <a href="{{ route('items.index') }}" class="btn btn-outline flex-1" title="Скинути фільтри">Скинути</a>
        </div>
    </form>

    <p class="mt-6 text-sm text-slate-500">Знайдено курсів: <strong>{{ $items->total() }}</strong></p>

    @if ($items->isEmpty())
        <div class="card mt-4 p-10 text-center">
            <p class="text-lg font-semibold text-navy-900">За вашим запитом нічого не знайдено</p>
            <p class="mt-1 text-slate-500">Спробуйте змінити умови пошуку або скинути фільтри.</p>
            <a href="{{ route('items.index') }}" class="btn btn-outline mt-4">Скинути фільтри</a>
        </div>
    @else
        <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                <x-item-card :item="$item" />
            @endforeach
        </div>
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
</div>
@endsection
