@php
    $styles = [
        'success' => 'border-emerald-300 bg-emerald-50 text-emerald-800',
        'warning' => 'border-amber-300 bg-amber-50 text-amber-800',
        'error' => 'border-red-300 bg-red-50 text-red-800',
    ];
@endphp
@foreach ($styles as $type => $class)
    @if (session($type))
        <div class="mx-auto mt-4 max-w-7xl px-4" data-flash role="status">
            <div class="flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm {{ $class }}">
                <span>{{ session($type) }}</span>
                <button type="button" data-flash-close class="font-bold opacity-60 hover:opacity-100" aria-label="Закрити">&times;</button>
            </div>
        </div>
    @endif
@endforeach
