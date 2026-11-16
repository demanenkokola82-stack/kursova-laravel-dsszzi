@extends('layouts.admin')

@section('title', 'Редагування курсу')

@section('admin')
<h1 class="text-2xl font-bold text-navy-900">Редагування курсу</h1>
<p class="text-slate-600">{{ $item->title }}</p>

@if ($errors->any())
    <div class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
        Зміни не збережено: виправте помилки у формі.
    </div>
@endif

<form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data" class="card mt-4 p-6" novalidate>
    @method('PUT')
    @include('admin.items._form')
    <div class="mt-6 flex gap-2">
        <button class="btn btn-primary">Зберегти зміни</button>
        <a href="{{ route('admin.items.show', $item) }}" class="btn btn-outline">Скасувати</a>
    </div>
</form>
@endsection
