@extends('layouts.app')

@section('title', 'Доступ заборонено')

@section('content')
<div class="mx-auto max-w-xl px-4 py-20 text-center">
    <p class="text-7xl font-extrabold text-red-200">403</p>
    <h1 class="mt-4 text-2xl font-bold text-navy-900">Доступ заборонено</h1>
    <p class="mt-2 text-slate-600">{{ $exception->getMessage() ?: 'У вас немає прав для перегляду цієї сторінки.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary mt-6">На головну</a>
</div>
@endsection
