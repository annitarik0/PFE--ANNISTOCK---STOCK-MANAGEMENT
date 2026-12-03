@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4 text-sm">
        <p class="text-muted">
            Showing <span class="font-semibold text-cream">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-cream">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-cream">{{ $paginator->total() }}</span>
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="btn-ghost btn-sm opacity-50" aria-disabled="true"><x-icon name="arrow-left" class="h-4 w-4" /><span class="sr-only">Previous</span></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-ghost btn-sm"><x-icon name="arrow-left" class="h-4 w-4" /><span class="sr-only">Previous</span></a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="hidden px-2 text-muted sm:inline">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="hidden min-h-[34px] min-w-[34px] place-items-center rounded-lg bg-gold/15 px-2 font-semibold text-gold sm:grid">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="hidden min-h-[34px] min-w-[34px] place-items-center rounded-lg px-2 text-muted hover:bg-raised hover:text-cream sm:grid" aria-label="Page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-ghost btn-sm"><x-icon name="arrow-right" class="h-4 w-4" /><span class="sr-only">Next</span></a>
            @else
                <span class="btn-ghost btn-sm opacity-50" aria-disabled="true"><x-icon name="arrow-right" class="h-4 w-4" /><span class="sr-only">Next</span></span>
            @endif
        </div>
    </nav>
@endif
