@if ($paginator->total() > 0)
    <nav class="tiny-pager" aria-label="Pagination">
        <p>Showing <strong>{{ number_format($paginator->firstItem() ?? 0) }}–{{ number_format($paginator->lastItem() ?? 0) }}</strong> of <strong>{{ number_format($paginator->total()) }}</strong></p>
        @if($paginator->hasPages())
        <div class="tiny-pager__pages">
            @if ($paginator->onFirstPage())
                <span class="tiny-pager__edge tiny-pager__disabled" aria-disabled="true" aria-label="Previous page"><x-icon name="chevron-left"/></span>
            @else
                <a class="tiny-pager__edge" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"><x-icon name="chevron-left"/></a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))<span class="tiny-pager__ellipsis" aria-hidden="true">{{ $element }}</span>@endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())<span class="tiny-pager__number tiny-pager__current" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
                        @else<a class="tiny-pager__number" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>@endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a class="tiny-pager__edge" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><x-icon name="chevron-right"/></a>
            @else
                <span class="tiny-pager__edge tiny-pager__disabled" aria-disabled="true" aria-label="Next page"><x-icon name="chevron-right"/></span>
            @endif
        </div>
        @endif
    </nav>
@endif
