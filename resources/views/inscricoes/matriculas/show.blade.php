<x-layouts.app title="Matrícula {{ $matricula->numero_matricula }}">
    <x-pagina-titulo titulo="Matrícula" subtitulo="Detalhes da matrícula do estudante." />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('matriculas.index') }}" class="btn btn-secondary">← Voltar</a>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('matriculas.edit', $matricula) }}" class="btn btn-secondary">Editar</a>
        @endif
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nº matrícula</p><p style="margin:4px 0 0; font-weight:700;">{{ $matricula->numero_matricula }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                    <p style="margin:4px 0 0;">
                        @if($matricula->estado === 'matriculado')<span class="badge badge-success">Matriculado</span>
                        @elseif($matricula->estado === 'concluida')<span class="badge badge-info">Concluída</span>
                        @else<span class="badge badge-danger">Anulada</span>@endif
                    </p>
                </div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data da matrícula</p><p style="margin:4px 0 0;">{{ optional($matricula->data_matricula)->format('d/m/Y') ?: '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0;">{{ $matricula->anoLectivo?->nome ?? '-' }}</p></div>
            </div>

            <hr style="margin:16px 0; border:none; border-top:1px solid var(--borda);">

            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estudante</p><p style="margin:4px 0 0; font-weight:600;">{{ $matricula->estudante?->nome_completo ?? '-' }}</p><p style="margin:2px 0 0; color:var(--texto-suave); font-size:13px;">{{ $matricula->estudante?->numero_estudante }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Curso</p><p style="margin:4px 0 0;">{{ $matricula->curso?->nome ?? '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nível/classe</p><p style="margin:4px 0 0;">{{ $matricula->nivel?->nome ?? '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Turma</p><p style="margin:4px 0 0;">{{ $matricula->turma?->nome ?? 'Sem turma' }} @if($matricula->turma)<span style="color:var(--texto-suave); font-size:12px;">({{ $matricula->turma->codigo }})</span>@endif</p></div>
            </div>

            @if($matricula->observacoes)
                <p style="margin:16px 0 0;"><span style="color:var(--texto-suave); font-size:13px;">Observações:</span><br>{{ $matricula->observacoes }}</p>
            @endif

            <p style="margin:16px 0 0; color:var(--texto-suave); font-size:12px;">Registado por: {{ $matricula->registadoPor?->nome ?? '-' }}</p>

            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                <div style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
                    @if($matricula->estado !== 'matriculado')
                        <form method="POST" action="{{ route('matriculas.estado', $matricula) }}">@csrf @method('PATCH')
                            <input type="hidden" name="estado" value="matriculado">
                            <button type="submit" class="btn btn-secondary">Marcar como matriculado</button>
                        </form>
                    @endif
                    @if($matricula->estado !== 'concluida')
                        <form method="POST" action="{{ route('matriculas.estado', $matricula) }}">@csrf @method('PATCH')
                            <input type="hidden" name="estado" value="concluida">
                            <button type="submit" class="btn btn-secondary">Marcar como concluída</button>
                        </form>
                    @endif
                    @if($matricula->estado !== 'anulada')
                        <form method="POST" action="{{ route('matriculas.estado', $matricula) }}" onsubmit="return confirm('Anular esta matrícula?');">@csrf @method('PATCH')
                            <input type="hidden" name="estado" value="anulada">
                            <button type="submit" class="btn btn-secondary">Anular matrícula</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
