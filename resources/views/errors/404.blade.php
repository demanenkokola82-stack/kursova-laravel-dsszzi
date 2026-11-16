@extends('layouts.app')

@section('title', 'Сторінку не знайдено')

@section('content')
<div class="mx-auto max-w-xl px-4 py-20 text-center">
    <p class="text-7xl font-extrabold text-navy-200">404</p>
    <h1 class="mt-4 text-2xl font-bold text-navy-900">Сторінку або курс не знайдено</h1>
    <p class="mt-2 text-slate-600">Можливо, запис було видалено або адресу введено з помилкою.</p>
    <a href="{{ route('items.index') }}" class="btn btn-primary mt-6">До каталогу курсів</a>
</div>
@endsection
