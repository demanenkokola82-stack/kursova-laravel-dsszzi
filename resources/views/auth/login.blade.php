@extends('layouts.app')

@section('title', 'Вхід')

@section('content')
<div class="mx-auto max-w-md px-4 py-12">
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-navy-900">Вхід до системи</h1>
        <p class="mt-1 text-sm text-slate-500">Увійдіть, щоб подавати заявки на навчання.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" novalidate>
            @csrf
            <div>
                <label for="email" class="label">Електронна пошта</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="input @error('email') input-error @enderror">
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="label">Пароль</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="input @error('password') input-error @enderror">
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300"> Запам'ятати мене
            </label>
            <button class="btn btn-primary w-full py-2.5">Увійти</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Немає облікового запису? <a href="{{ route('register') }}" class="font-semibold text-navy-600 hover:underline">Зареєструватися</a>
        </p>
    </div>
</div>
@endsection
