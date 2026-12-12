@if ($paginator->hasPages())
    <div class="pagination">
        @if ($paginator->onFirstPage())
            <span class="page-link is-disabled">السابق</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">السابق</a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page == $paginator->currentPage())
                <span class="page-link is-current">{{ $page }}</span>
            @else
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">التالي</a>
        @else
            <span class="page-link is-disabled">التالي</span>
        @endif

        <span class="info">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} من {{ $paginator->total() }}</span>
    </div>
@endif
