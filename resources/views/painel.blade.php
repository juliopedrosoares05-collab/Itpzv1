<x-layouts.app title="Painel">
    <x-pagina-titulo titulo="Painel" subtitulo="Resumo por perfil: {{ $perfilLabel }}." />

    <p style="margin:0 0 16px; color:var(--texto-suave); font-size:14px;">
        Bem-vindo, <strong style="color:var(--texto);">{{ $utilizador->name }}</strong>.
    </p>

    @if($aviso)
        <div class="alert alert-info" role="status" style="margin-bottom:16px;">
            <div>{{ $aviso }}</div>
        </div>
    @endif

    @if($indicadores !== [])
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:12px; margin-bottom:20px;">
            @foreach($indicadores as $indicador)
                <div class="card"><div class="card-body">
                    <p style="margin:0; color:var(--texto-suave); font-size:13px;">{{ $indicador['rotulo'] }}</p>
                    <p style="margin:6px 0 0; font-size:20px; font-weight:700; word-break:break-word;">{{ $indicador['valor'] }}</p>
                </div></div>
            @endforeach
        </div>
    @endif

    @if($links !== [])
        <h2 style="margin:0 0 10px; font-size:16px; color:var(--texto);">Atalhos</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:12px;">
            @foreach($links as $link)
                <div class="card"><div class="card-body">
                    <p style="margin:0 0 4px; font-weight:700; color:var(--texto);">{{ $link['rotulo'] }}</p>
                    <p style="margin:0 0 12px; color:var(--texto-suave); font-size:13px;">{{ $link['descricao'] }}</p>
                    <a href="{{ route($link['rota']) }}" class="btn btn-secondary btn-sm">Abrir</a>
                </div></div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
