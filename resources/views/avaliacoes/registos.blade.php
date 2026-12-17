<x-layouts.app title="Avaliações registadas">
    <x-pagina-titulo titulo="Avaliações registadas"
        subtitulo="Lista de avaliações e notas lançadas por turma e disciplina." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('avaliacoes.registos') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="turma_id">Turma</label>
                    <select class="form-input" id="turma_id" name="turma_id">
                        <option value="">Todas as turmas</option>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id }}" @selected(request('turma_id') == $turma->id)>
                                {{ $turma->anoLectivo?->nome }} - {{ $turma->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo filtros-campo--largo">
                    <label class="form-label" for="disciplina_id">Disciplina</label>
                    <select class="form-input" id="disciplina_id" name="disciplina_id">
                        <option value="">Todas as disciplinas</option>
                        @foreach($disciplinas as $disciplina)
                            <option value="{{ $disciplina->id }}" @selected(request('disciplina_id') == $disciplina->id)>{{ $disciplina->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('avaliacoes.registos') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes">
        <a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary">&larr; Voltar à matriz</a>
        @if(auth()->user()?->hasAnyRole(['administrador', 'secretaria', 'professor']))
            <a href="{{ route('avaliacoes.create') }}" class="btn btn-primary">Nova avaliação</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Avaliação</th>
                        <th>Turma</th>
                        <th>Disciplina</th>
                        <th class="col-num">Peso</th>
                        <th class="col-num">Notas</th>
                        <th class="texto-direita">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($avaliacoes as $avaliacao)
                        <tr>
                            <td style="font-weight:600;">
                                {{ $avaliacao->nome }}
                                @if($avaliacao->periodoAcademico)
                                    <div class="form-hint">{{ $avaliacao->periodoAcademico->nome }}</div>
                                @endif
                            </td>
                            <td>
                                {{ $avaliacao->turma?->nome ?? '—' }}
                                <div class="form-hint">{{ $avaliacao->turma?->anoLectivo?->nome }}</div>
                            </td>
                            <td>{{ $avaliacao->disciplina?->nome ?? '—' }}</td>
                            <td class="col-num">{{ number_format((float) $avaliacao->peso, 2, ',', '.') }}</td>
                            <td class="col-num">{{ $avaliacao->notas_count }}</td>
                            <td class="texto-direita">
                                <a href="{{ route('avaliacoes.show', $avaliacao) }}" class="btn btn-secondary btn-sm">Abrir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:16px 14px; color:var(--texto-suave);">
                                Nenhuma avaliação registada para os filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($avaliacoes->hasPages())
            <div class="card-footer">{{ $avaliacoes->links() }}</div>
        @endif
    </div>
</x-layouts.app>
