@props(['passo' => 1, 'total' => 2, 'etapas' => []])
@php
    $percent = $total > 0 ? (int) round(($passo / $total) * 100) : 0;
@endphp
<div class="passos" aria-label="Progresso do registo">
    <p class="passos-contador">Passo {{ $passo }} de {{ $total }}</p>
    <div class="passos-lista" role="list">
        @foreach($etapas as $i => $etapa)
            @php
                $n = $i + 1;
                $estado = $n < $passo ? 'concluido' : ($n === $passo ? 'activo' : 'futuro');
            @endphp
            <div class="passos-item passos-item-{{ $estado }}" role="listitem" aria-current="{{ $n === $passo ? 'step' : 'false' }}">
                <span class="passos-circulo" aria-hidden="true">
                    @if($estado === 'concluido')
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M4 10.5l4 4 8-8.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @else
                        {{ $n }}
                    @endif
                </span>
                <span class="passos-titulo">
                    <span class="sr-only">{{ $estado === 'concluido' ? 'Concluído: ' : ($estado === 'activo' ? 'Passo actual: ' : 'Passo futuro: ') }}</span>
                    {{ $etapa }}
                </span>
            </div>
        @endforeach
    </div>
    <div class="passos-barra" aria-hidden="true">
        <div class="passos-barra-preenchida" style="width: {{ $percent }}%;"></div>
    </div>
</div>
