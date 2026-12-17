@if ($paginator->hasPages())
    <nav class="paginacao" role="navigation" aria-label="Paginação">
        <p class="paginacao-info">
            A mostrar <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
            de <strong>{{ $paginator->total() }}</strong> registos
        </p>

        <ul class="paginacao-lista">
            @if ($paginator->onFirstPage())
                <li><span class="paginacao-item is-disabled" aria-disabled="true">Anterior</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="paginacao-item" rel="prev">Anterior</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="paginacao-item is-dots">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="paginacao-item is-active" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="paginacao-item">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="paginacao-item" rel="next">Seguinte</a></li>
            @else
                <li><span class="paginacao-item is-disabled" aria-disabled="true">Seguinte</span></li>
            @endif
        </ul>
    </nav>
@endif
