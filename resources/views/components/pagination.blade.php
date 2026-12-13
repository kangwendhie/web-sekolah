@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-12 flex items-center justify-center gap-1.5">
        @if ($paginator->onFirstPage())
            <span class="flex size-10 items-center justify-center rounded-full text-slate-300"><x-heroicon-m-chevron-left class="size-5" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex size-10 items-center justify-center rounded-full text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50" aria-label="Sebelumnya"><x-heroicon-m-chevron-left class="size-5" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-slate-400">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex size-10 items-center justify-center rounded-full bg-primary-600 text-sm font-bold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="hidden size-10 items-center justify-center rounded-full text-sm font-semibold text-slate-600 hover:bg-slate-100 sm:flex">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex size-10 items-center justify-center rounded-full text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50" aria-label="Berikutnya"><x-heroicon-m-chevron-right class="size-5" /></a>
        @else
            <span class="flex size-10 items-center justify-center rounded-full text-slate-300"><x-heroicon-m-chevron-right class="size-5" /></span>
        @endif
    </nav>
@endif
