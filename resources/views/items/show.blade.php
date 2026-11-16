@extends('layouts.app')

@section('title', $item->title)

@section('content')
@php
    $active = $item->activeCount();
    $free = $item->availableSeats();
    $percent = $item->capacity ? min(100, round($active / $item->capacity * 100)) : 0;
@endphp
<div class="mx-auto max-w-7xl px-4 py-8">
    <nav class="mb-4 text-sm text-slate-500">
        <a href="{{ route('items.index') }}" class="hover:text-navy-700">Каталог курсів</a>
        <span class="mx-1">/</span>
        <span class="text-slate-700">{{ $item->category->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-3">
        <article class="card overflow-hidden lg:col-span-2">
            <x-item-image :item="$item" class="aspect-[16/7]" />
            <div class="p-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-navy-50 text-navy-700">{{ $item->category->name }}</span>
                    @unless ($item->isPublished())
                        <x-status-badge :status="$item->status" :label="$item->statusLabel()" />
                    @endunless
                </div>
                <h1 class="mt-3 text-2xl font-bold text-navy-900 sm:text-3xl">{{ $item->title }}</h1>
                <div class="mt-4 space-y-3 leading-relaxed text-slate-700">
                    {!! nl2br(e($item->description)) !!}
                </div>
            </div>
        </article>

        <aside class="space-y-4">
            <div class="card p-5">
                <h2 class="font-semibold text-navy-900">Інформація про курс</h2>
                <dl class="mt-3 divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between py-2"><dt class="text-slate-500">Початок</dt><dd class="font-medium">{{ $item->starts_at->format('d.m.Y, H:i') }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-slate-500">Завершення</dt><dd class="font-medium">{{ $item->ends_at->format('d.m.Y, H:i') }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-slate-500">Максимум місць</dt><dd class="font-medium">{{ $item->capacity }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-slate-500">Активних заявок</dt><dd class="font-medium">{{ $active }}</dd></div>
                    <div class="flex justify-between py-2"><dt class="text-slate-500">Вільних місць</dt>
                        <dd class="font-bold {{ $free ? 'text-olive-700' : 'text-red-600' }}" data-testid="free-seats">{{ $free }}</dd></div>
                </dl>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200" title="Заповненість {{ $percent }}%">
                    <div class="h-full rounded-full {{ $percent >= 100 ? 'bg-red-500' : 'bg-olive-500' }}" style="width: {{ $percent }}%"></div>
                </div>
            </div>

            <div class="card p-5">
                <h2 class="mb-3 font-semibold text-navy-900">Запис на навчання</h2>
                @guest
                    <p class="text-sm text-slate-600">Щоб подати заявку, увійдіть до системи або створіть обліковий запис.</p>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary flex-1">Увійти</a>
                        <a href="{{ route('register') }}" class="btn btn-outline flex-1">Реєстрація</a>
                    </div>
                @else
                    @if ($myApplication?->isActive())
                        <div class="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">
                            Ви подали заявку {{ $myApplication->updated_at->format('d.m.Y') }}. Статус: <strong>активна</strong>.
                        </div>
                        <form method="POST" action="{{ route('applications.destroy', $myApplication) }}" class="mt-3"
                              data-confirm="Скасувати заявку на курс «{{ $item->title }}»?">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger w-full">Скасувати заявку</button>
                        </form>
                    @elseif (! $item->isPublished())
                        <p class="text-sm text-slate-600">Курс перенесено до архіву — запис закрито.</p>
                    @elseif ($item->hasStarted())
                        <p class="text-sm text-slate-600">Навчання вже розпочалося — запис закрито.</p>
                    @elseif ($free === 0)
                        <p class="rounded-lg bg-red-50 p-3 text-sm text-red-700">Усі місця зайняті. Подання нових заявок заблоковано.</p>
                    @else
                        @if ($myApplication)
                            <p class="mb-3 text-sm text-slate-500">Вашу попередню заявку було скасовано. Ви можете подати її повторно.</p>
                        @endif
                        <form method="POST" action="{{ route('applications.store', $item) }}">
                            @csrf
                            <button class="btn btn-gold w-full py-3 text-base">Подати заявку</button>
                        </form>
                    @endif
                @endguest
            </div>
        </aside>
    </div>
</div>
@endsection
