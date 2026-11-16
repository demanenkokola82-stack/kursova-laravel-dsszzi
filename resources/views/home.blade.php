@extends('layouts.app')

@section('title', 'Головна')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-700 text-white">
    <svg class="absolute -right-24 -bottom-24 h-[28rem] w-[28rem] text-white/5" viewBox="0 0 200 200" aria-hidden="true">
        <g fill="none" stroke="currentColor" stroke-width="6">
            <circle cx="100" cy="100" r="30"/><circle cx="100" cy="100" r="55"/><circle cx="100" cy="100" r="80"/>
        </g>
    </svg>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-16 md:grid-cols-5 md:py-20">
        <div class="md:col-span-3">
            <p class="mb-3 inline-block rounded-full bg-gold-400/15 px-3 py-1 text-xs font-semibold tracking-wide text-gold-400 uppercase">
                Фахова підготовка · Державна служба спеціального зв'язку
            </p>
            <h1 class="text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                Запис на курси підвищення кваліфікації військовослужбовців
            </h1>
            <p class="mt-5 max-w-2xl text-lg text-navy-100">
                {{ config('app.name') }} — єдиний WEB-сервіс, де військовослужбовець може переглянути актуальні курси
                з кібербезпеки, спеціального зв'язку та захисту інформації, подати заявку на навчання
                і відстежувати її статус в особистому кабінеті.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('items.index') }}" class="btn btn-gold px-6 py-3 text-base">Перейти до каталогу</a>
                @auth
                    <a href="{{ route('cabinet') }}" class="btn border border-white/30 px-6 py-3 text-base text-white hover:bg-white/10">Особистий кабінет</a>
                @else
                    <a href="{{ route('register') }}" class="btn border border-white/30 px-6 py-3 text-base text-white hover:bg-white/10">Зареєструватися</a>
                    <a href="{{ route('login') }}" class="btn px-6 py-3 text-base text-navy-100 hover:text-white">Увійти</a>
                @endauth
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 self-center md:col-span-2">
            <div class="rounded-xl bg-white/10 p-5 backdrop-blur">
                <p class="text-4xl font-extrabold text-gold-400">{{ $stats['courses'] }}</p>
                <p class="mt-1 text-sm text-navy-100">актуальних курсів</p>
            </div>
            <div class="rounded-xl bg-white/10 p-5 backdrop-blur">
                <p class="text-4xl font-extrabold text-gold-400">{{ $stats['categories'] }}</p>
                <p class="mt-1 text-sm text-navy-100">напрями підготовки</p>
            </div>
            <div class="col-span-2 rounded-xl bg-white/10 p-5 text-sm text-navy-100 backdrop-blur">
                <p class="font-semibold text-white">Як записатися на навчання</p>
                <ol class="mt-2 list-inside list-decimal space-y-1">
                    <li>Оберіть курс у каталозі.</li>
                    <li>Увійдіть або зареєструйтеся.</li>
                    <li>Натисніть «Подати заявку».</li>
                    <li>Слідкуйте за статусом у кабінеті.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-navy-900">Актуальні курси</h2>
            <p class="text-slate-600">Найближчі навчальні потоки, на які відкрито запис.</p>
        </div>
        <a href="{{ route('items.index') }}" class="btn btn-outline">Усі курси &rarr;</a>
    </div>

    @if ($upcoming->isEmpty())
        <div class="card p-8 text-center text-slate-500">Наразі немає запланованих курсів.</div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($upcoming as $item)
                <x-item-card :item="$item" />
            @endforeach
        </div>
    @endif
</section>
@endsection
