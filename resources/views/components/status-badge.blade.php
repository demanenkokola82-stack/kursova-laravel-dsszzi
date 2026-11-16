@props(['status', 'label'])
@php
    $colors = [
        'published' => 'bg-emerald-100 text-emerald-800',
        'active' => 'bg-emerald-100 text-emerald-800',
        'draft' => 'bg-slate-200 text-slate-700',
        'archived' => 'bg-amber-100 text-amber-800',
        'cancelled' => 'bg-red-100 text-red-700',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'badge '.($colors[$status] ?? 'bg-slate-100 text-slate-700')]) }}>{{ $label }}</span>
