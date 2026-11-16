@extends('layouts.app')

@section('title', 'Особистий кабінет')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-3xl font-bold text-navy-900">Особистий кабінет</h1>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-navy-700 text-xl font-bold text-gold-400">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-lg font-semibold text-navy-900">{{ $user->name }}</p>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                </div>
            </div>
            <dl class="mt-5 divide-y divide-slate-100 text-sm">
                <div class="flex justify-between py-2"><dt class="text-slate-500">Роль</dt><dd>{{ $user->isAdmin() ? 'Адміністратор' : 'Військовослужбовець' }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Зареєстровано</dt><dd>{{ $user->created_at->format('d.m.Y') }}</dd></div>
                <div class="flex justify-between py-2"><dt class="text-slate-500">Активних заявок</dt><dd class="font-semibold">{{ $applications->where('status', 'active')->count() }}</dd></div>
            </dl>
        </section>

        <section class="card overflow-hidden lg:col-span-2">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-navy-900">Мої заявки</h2>
            </div>
            @if ($applications->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-slate-600">Ви ще не подали жодної заявки.</p>
                    <a href="{{ route('items.index') }}" class="btn btn-primary mt-4">Обрати курс</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead><tr><th>Курс</th><th>Початок курсу</th><th>Дата заявки</th><th>Статус</th><th></th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @foreach ($applications as $application)
                            <tr>
                                <td>
                                    <a href="{{ route('items.show', $application->item) }}" class="font-medium text-navy-700 hover:underline">{{ $application->item->title }}</a>
                                    <p class="text-xs text-slate-500">{{ $application->item->category->name }}</p>
                                </td>
                                <td class="whitespace-nowrap">{{ $application->item->starts_at->format('d.m.Y') }}</td>
                                <td class="whitespace-nowrap">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                                <td><x-status-badge :status="$application->status" :label="$application->statusLabel()" /></td>
                                <td class="text-right">
                                    @if ($application->isActive())
                                        <form method="POST" action="{{ route('applications.destroy', $application) }}" data-confirm="Скасувати заявку на курс «{{ $application->item->title }}»?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline text-red-600">Скасувати</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
