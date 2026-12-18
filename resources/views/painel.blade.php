<x-layouts.app title="Painel">
    <x-pagina-titulo titulo="Painel" subtitulo="Resumo por perfil: {{ $perfilLabel }}." />

    @if(auth()->user()?->hasRole('aluno'))
        <div class="card" style="background:var(--verde); border-color:var(--verde); margin-bottom:16px;">
            <div class="card-body">
                <p style="margin:0; color:var(--marca-texto); font-size:13px; opacity:.9;">Bem-vindo,</p>
                <p style="margin:4px 0 0; color:var(--marca-texto); font-size:22px; font-weight:700;">{{ $utilizador->name }}</p>
                <p style="margin:6px 0 0; color:var(--marca-texto); font-size:14px; opacity:.9;">Resumo por perfil: {{ $perfilLabel }}.</p>
            </div>
        </div>
    @else
        <p style="margin:0 0 16px; color:var(--texto-suave); font-size:14px;">
            Bem-vindo, <strong style="color:var(--texto);">{{ $utilizador->name }}</strong>.
        </p>
    @endif

    @if($aviso)
        <div class="alert alert-info" role="status" style="margin-bottom:16px;">
            <div>{{ $aviso }}</div>
        </div>
    @endif

    @if($indicadores !== [])
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:12px; margin-bottom:20px;">
            @foreach($indicadores as $indicador)
                <div class="card" style="border-left:4px solid var(--verde);"><div class="card-body">
                    <p style="margin:0; color:var(--texto-suave); font-size:13px;">{{ $indicador['rotulo'] }}</p>
                    <p style="margin:6px 0 0; font-size:20px; font-weight:700; word-break:break-word; color:var(--verde);">{{ $indicador['valor'] }}</p>
                </div></div>
            @endforeach
        </div>
    @endif

    @if($links !== [])
        <h2 style="margin:0 0 10px; font-size:16px; color:var(--verde);">Atalhos</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:12px;">
            @foreach($links as $link)
                <div class="card"><div class="card-body">
                    <p style="margin:0 0 4px; font-weight:700; color:var(--texto);">{{ $link['rotulo'] }}</p>
                    <p style="margin:0 0 12px; color:var(--texto-suave); font-size:13px;">{{ $link['descricao'] }}</p>
                    <a href="{{ route($link['rota']) }}" class="btn btn-sm" style="background:var(--verde); color:var(--marca-texto); border:1px solid var(--verde);">Abrir</a>
                </div></div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
