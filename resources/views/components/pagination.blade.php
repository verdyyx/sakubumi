@if ($paginator->hasPages())
    <nav class="pagination-wrap" role="navigation" aria-label="Navigasi halaman">
        <div class="text-muted" style="font-size: 0.85rem;">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>
        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-sm is-loading" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary btn-sm" rel="prev">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="text-muted" style="padding: 0 0.35rem;">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn-primary btn-sm" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="btn btn-secondary btn-sm">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary btn-sm" rel="next">Berikutnya</a>
            @else
                <span class="btn btn-secondary btn-sm is-loading" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
