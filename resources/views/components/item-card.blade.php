@props(['item'])
@php $free = $item->availableSeats(); @endphp
<article class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <x-item-image :item="$item" class="aspect-video" />
    <div class="flex flex-1 flex-col gap-3 p-5">
        <span class="badge self-start bg-navy-50 text-navy-700">{{ $item->category->name }}</span>
        <h3 class="text-lg font-bold leading-snug text-navy-900">{{ $item->title }}</h3>
        <p class="text-sm text-slate-600">{{ \Illuminate\Support\Str::limit(strtok($item->description, "\n"), 130) }}</p>
        <dl class="mt-auto grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-sm">
            <div>
                <dt class="text-xs text-slate-500">Початок</dt>
                <dd class="font-semibold">{{ $item->starts_at->format('d.m.Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Вільних місць</dt>
                <dd class="font-semibold {{ $free === 0 ? 'text-red-600' : 'text-olive-700' }}">
                    {{ $free === 0 ? 'Немає' : $free.' з '.$item->capacity }}
                </dd>
            </div>
        </dl>
        <a href="{{ route('items.show', $item) }}" class="btn btn-primary w-full">Детальніше</a>
    </div>
</article>
