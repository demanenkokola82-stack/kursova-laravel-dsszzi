@extends('layouts.admin')

@section('title', 'Новий курс')

@section('admin')
<h1 class="text-2xl font-bold text-navy-900">Створення курсу</h1>

@if ($errors->any())
    <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
        Форму не збережено: виправте {{ $errors->count() }} помилк{{ $errors->count() === 1 ? 'у' : 'и' }} нижче.
    </div>
@endif

<form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data" class="card mt-4 p-6" novalidate>
    @include('admin.items._form')
    <div class="mt-6 flex gap-2">
        <button class="btn btn-primary">Зберегти курс</button>
        <a href="{{ route('admin.items.index') }}" class="btn btn-outline">Скасувати</a>
    </div>
</form>
@endsection
