@if($paginator->hasPages())
<nav class="nl-pagination" aria-label="Páginas de resultados">
    <p class="muted">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }} resultados · Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</p>
    <div class="nl-pagination-links">
        @if($paginator->onFirstPage())<span aria-disabled="true">← Anterior</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Anterior</a>@endif
        @foreach($elements as $element)
            @if(is_string($element))<span aria-hidden="true">{{ $element }}</span>@else
                @foreach($element as $page=>$url)
                    @if($page === $paginator->currentPage())<span aria-current="page" aria-label="Página {{ $page }}">{{ $page }}</span>@else<a href="{{ $url }}" aria-label="Ir a página {{ $page }}">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente →</a>@else<span aria-disabled="true">Siguiente →</span>@endif
    </div>
</nav>
@endif
