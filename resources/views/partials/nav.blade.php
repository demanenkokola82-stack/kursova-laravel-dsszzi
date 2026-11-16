@php
    $link = fn (string $route, string $pattern) => request()->routeIs($pattern)
        ? 'text-gold-400 font-semibold'
        : 'text-navy-100 hover:text-white';
@endphp
<header class="sticky top-0 z-40 bg-navy-900 shadow-lg">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <svg class="h-9 w-9 shrink-0" viewBox="0 0 32 32" aria-hidden="true">
                <rect width="32" height="32" rx="7" fill="#1b345f"/>
                <path d="M16 5l9 4v6.5c0 5.2-3.8 9.6-9 10.5-5.2-.9-9-5.3-9-10.5V9z" fill="#f2c94c"/>
                <path d="M11 16.5a5 5 0 0 1 10 0M13.5 16.5a2.5 2.5 0 0 1 5 0" stroke="#132646" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                <circle cx="16" cy="17" r="1.3" fill="#132646"/>
            </svg>
            <span class="leading-tight">
                <span class="block text-base font-bold text-white">{{ config('app.name') }}</span>
                <span class="hidden text-xs text-navy-200 sm:block">Підвищення кваліфікації військовослужбовців ДССЗЗІ</span>
            </span>
        </a>

        <button type="button" class="rounded-md p-2 text-navy-100 hover:bg-navy-800 md:hidden" data-menu-toggle aria-expanded="false" aria-label="Меню">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <div data-menu class="absolute inset-x-0 top-full hidden flex-col gap-1 bg-navy-900 px-4 pb-4 md:static md:flex md:flex-row md:items-center md:gap-6 md:p-0">
            <a href="{{ route('home') }}" class="py-2 text-sm {{ $link('home', 'home') }}">Головна</a>
            <a href="{{ route('items.index') }}" class="py-2 text-sm {{ $link('items', 'items.*') }}">Каталог курсів</a>
            @auth
                <a href="{{ route('cabinet') }}" class="py-2 text-sm {{ $link('cabinet', 'cabinet') }}">Особистий кабінет</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="py-2 text-sm {{ $link('admin', 'admin.*') }}">Адмінпанель</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="md:ml-2">
                    @csrf
                    <button class="btn btn-sm btn-outline w-full md:w-auto">Вийти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="py-2 text-sm {{ $link('login', 'login') }}">Вхід</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-gold">Реєстрація</a>
            @endauth
        </div>
    </nav>
</header>
