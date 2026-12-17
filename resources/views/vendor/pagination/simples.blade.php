@if ($paginator->hasPages())
    <nav class="paginacao" role="navigation" aria-label="Paginação">
        <ul class="paginacao-lista">
            @if ($paginator->onFirstPage())
                <li><span class="paginacao-item is-disabled" aria-disabled="true">Anterior</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="paginacao-item" rel="prev">Anterior</a></li>
            @endif

            <li><span class="paginacao-item is-active" aria-current="page">{{ $paginator->currentPage() }}</span></li>

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="paginacao-item" rel="next">Seguinte</a></li>
            @else
                <li><span class="paginacao-item is-disabled" aria-disabled="true">Seguinte</span></li>
            @endif
        </ul>
    </nav>
@endif
