<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Головна') — {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%23132646'/><path d='M16 6l9 4v6c0 5-4 9-9 10-5-1-9-5-9-10v-6z' fill='%23f2c94c'/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-100 font-sans text-slate-800 antialiased">

@include('partials.nav')

<main class="flex-1">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="mt-12 border-t border-navy-800 bg-navy-900 text-navy-200">
    <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }} — навчальний WEB-застосунок (курсова робота).</p>
        <p class="text-navy-200/70">Laravel · Blade · Tailwind CSS · MariaDB/MySQL</p>
    </div>
</footer>
</body>
</html>
