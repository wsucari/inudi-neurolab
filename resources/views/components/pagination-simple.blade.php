@if($paginator->hasPages())
<nav class="nl-pagination" aria-label="Páginas de resultados"><div class="nl-pagination-links">
@if($paginator->onFirstPage())<span aria-disabled="true">← Anterior</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Anterior</a>@endif
<span aria-current="page">Página {{ $paginator->currentPage() }}</span>
@if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente →</a>@else<span aria-disabled="true">Siguiente →</span>@endif
</div></nav>
@endif
