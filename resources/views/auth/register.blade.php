@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
<div class="mx-auto max-w-md px-4 py-12">
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-navy-900">Реєстрація</h1>
        <p class="mt-1 text-sm text-slate-500">Створіть обліковий запис військовослужбовця.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" novalidate>
            @csrf
            <div>
                <label for="name" class="label">Прізвище та ім'я</label>
                <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="input @error('name') input-error @enderror">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="label">Електронна пошта</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="input @error('email') input-error @enderror">
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="label">Пароль</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="input @error('password') input-error @enderror">
                <p class="mt-1 text-xs text-slate-500">Не менше 8 символів, літери та цифри.</p>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Підтвердження пароля</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
            </div>
            <button class="btn btn-primary w-full py-2.5">Створити обліковий запис</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Вже зареєстровані? <a href="{{ route('login') }}" class="font-semibold text-navy-600 hover:underline">Увійти</a>
        </p>
    </div>
</div>
@endsection
