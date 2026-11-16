@props(['item'])
@if ($item->imageUrl())
    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy" {{ $attributes->merge(['class' => 'w-full object-cover bg-navy-800']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex w-full items-center justify-center bg-gradient-to-br from-navy-700 to-navy-900']) }}>
        <svg class="h-14 w-14 text-gold-400/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M12 3l7 3v5c0 4.4-3 8.3-7 9.5C8 19.3 5 15.4 5 11V6z"/><path d="M9 12l2 2 4-4"/>
        </svg>
    </div>
@endif
