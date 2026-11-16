@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex flex-col gap-6 lg:flex-row">
        <aside class="lg:w-60 lg:shrink-0">
            <div class="card p-3">
                <p class="px-3 pt-1 pb-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">Адміністрування</p>
                @php
                    $nav = [
                        ['admin.dashboard', 'admin.dashboard', 'Панель керування'],
                        ['admin.items.index', 'admin.items.*', 'Курси'],
                        ['admin.items.create', 'admin.items.create', '+ Новий курс'],
                        ['admin.statistics', 'admin.statistics', 'Статистика'],
                    ];
                @endphp
                <nav class="flex gap-1 overflow-x-auto lg:flex-col">
                    @foreach ($nav as [$route, $pattern, $label])
                        @php $active = request()->routeIs($pattern) && ! ($route === 'admin.items.index' && request()->routeIs('admin.items.create')); @endphp
                        <a href="{{ route($route) }}"
                           class="whitespace-nowrap rounded-lg px-3 py-2 text-sm {{ $active ? 'bg-navy-700 font-semibold text-white' : 'text-slate-700 hover:bg-slate-100' }}">{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
        </aside>
        <div class="min-w-0 flex-1">
            @yield('admin')
        </div>
    </div>
</div>
@endsection
