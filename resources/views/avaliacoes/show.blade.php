<x-layouts.app title="Avaliação - {{ $avaliacao->nome }}">
    <x-pagina-titulo titulo="{{ $avaliacao->nome }}" subtitulo="Lançamento de notas (0 a 20)." />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary">← Voltar</a>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria','professor']))
            <a href="{{ route('avaliacoes.edit', $avaliacao) }}" class="btn btn-secondary">Editar avaliação</a>
        @endif
    </div>

    <div class="card" style="margin-bottom:16px;"><div class="card-body">
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Turma</p><p style="margin:4px 0 0; font-weight:600;">{{ $avaliacao->turma?->nome ?? '-' }}</p><p style="margin:2px 0 0; color:var(--texto-suave); font-size:12px;">{{ $avaliacao->turma?->anoLectivo?->nome }} / {{ $avaliacao->turma?->curso?->codigo }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Disciplina</p><p style="margin:4px 0 0;">{{ $avaliacao->disciplina?->nome ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Peso</p><p style="margin:4px 0 0;">{{ number_format((float)$avaliacao->peso, 2, ',', '.') }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data</p><p style="margin:4px 0 0;">{{ optional($avaliacao->data_avaliacao)->format('d/m/Y') ?: '-' }}</p></div>
        </div>
    </div></div>

    <div class="card"><div class="card-body">
        <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Notas dos estudantes</h3>
        @if($matriculas->isEmpty())
            <p style="margin:0; color:var(--texto-suave);">Não há estudantes matriculados nesta turma.</p>
        @else
            <form method="POST" action="{{ route('avaliacoes.notas.guardar', $avaliacao) }}">
                @csrf
                <div style="overflow-x:auto;">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th style="text-align:left; padding:10px 12px;">Nº estudante</th>
                                <th style="text-align:left; padding:10px 12px;">Nome</th>
                                <th style="text-align:left; padding:10px 12px;">Nota (0–20)</th>
                                <th style="text-align:left; padding:10px 12px;">Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matriculas as $i => $mat)
                                @php($nota = $notas->get($mat->id))
                                <tr>
                                    <td style="padding:10px 12px;">{{ $mat->estudante?->numero_estudante }}</td>
                                    <td style="padding:10px 12px;">{{ $mat->estudante?->nome_completo }}</td>
                                    <td style="padding:10px 12px; width:140px;">
                                        <input type="hidden" name="notas[{{ $i }}][matricula_id]" value="{{ $mat->id }}">
                                        <input class="form-input" name="notas[{{ $i }}][valor]" type="number" min="0" max="20" step="0.01" value="{{ old("notas.$i.valor", $nota?->valor) }}" placeholder="0-20">
                                    </td>
                                    <td style="padding:10px 12px;">
                                        <input class="form-input" name="notas[{{ $i }}][observacao]" value="{{ old("notas.$i.observacao", $nota?->observacao) }}" placeholder="Opcional">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @error('notas.*.valor')<p style="margin:10px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                @if(auth()->user()?->hasAnyRole(['administrador','secretaria','professor']))
                    <div style="margin-top:14px;">
                        <button type="submit" class="btn btn-primary">Guardar notas</button>
                    </div>
                @endif
            </form>
        @endif
    </div></div>
</x-layouts.app>
