@if ($paginator->total() > 0)
    <nav class="tiny-pager" role="navigation" aria-label="Pagination">
        <p class="tiny-pager__summary">
            Showing <strong>{{ number_format($paginator->firstItem()) }}–{{ number_format($paginator->lastItem()) }}</strong>
            of <strong>{{ number_format($paginator->total()) }}</strong>
        </p>
        <div class="tiny-pager__pages">
            @if ($paginator->onFirstPage())
                <span class="tiny-pager__edge tiny-pager__disabled" aria-disabled="true" title="Previous page" aria-label="Previous page"><span aria-hidden="true">‹</span></span>
            @else
                <a class="tiny-pager__edge" href="{{ $paginator->previousPageUrl() }}" rel="prev" title="Previous page" aria-label="Previous page"><span aria-hidden="true">‹</span></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="tiny-pager__ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="tiny-pager__number tiny-pager__current" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
                        @else
                            <a class="tiny-pager__number" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="tiny-pager__edge" href="{{ $paginator->nextPageUrl() }}" rel="next" title="Next page" aria-label="Next page"><span aria-hidden="true">›</span></a>
            @else
                <span class="tiny-pager__edge tiny-pager__disabled" aria-disabled="true" title="Next page" aria-label="Next page"><span aria-hidden="true">›</span></span>
            @endif
        </div>
    </nav>
@endif
