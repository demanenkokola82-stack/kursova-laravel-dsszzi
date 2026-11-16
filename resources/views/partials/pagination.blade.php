@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Навігація сторінками" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-sm text-slate-500">
            Показано {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} з {{ $paginator->total() }}
        </p>
        <ul class="flex flex-wrap items-center gap-1 text-sm">
            @php $base = 'flex h-9 min-w-9 items-center justify-center rounded-lg border px-3'; @endphp
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $base }} cursor-not-allowed border-slate-200 bg-slate-50 text-slate-300">&laquo;</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $base }} border-slate-300 bg-white text-slate-700 hover:bg-navy-50" aria-label="Попередня">&laquo;</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="{{ $base }} border-transparent text-slate-400">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $base }} border-navy-700 bg-navy-700 font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $base }} border-slate-300 bg-white text-slate-700 hover:bg-navy-50" aria-label="Сторінка {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $base }} border-slate-300 bg-white text-slate-700 hover:bg-navy-50" aria-label="Наступна">&raquo;</a>
                @else
                    <span class="{{ $base }} cursor-not-allowed border-slate-200 bg-slate-50 text-slate-300">&raquo;</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
