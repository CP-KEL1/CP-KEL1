@if ($paginator->hasPages())
    <nav class="kk-pagination" role="navigation" aria-label="Navigasi Halaman">
        @if (method_exists($paginator, 'total'))
            <div class="kk-pagination-info">
                Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
                dari <strong>{{ $paginator->total() }}</strong> data
            </div>
        @endif

        <div class="kk-pagination-list">
            @if ($paginator->onFirstPage())
                <span class="kk-page-btn disabled" aria-disabled="true" aria-label="Halaman sebelumnya">‹</span>
            @else
                <a class="kk-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">‹</a>
            @endif

            @if (!empty($elements))
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="kk-page-ellipsis" aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="kk-page-btn active" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="kk-page-btn" href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif

            @if ($paginator->hasMorePages())
                <a class="kk-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">›</a>
            @else
                <span class="kk-page-btn disabled" aria-disabled="true" aria-label="Halaman berikutnya">›</span>
            @endif
        </div>
    </nav>
@endif
