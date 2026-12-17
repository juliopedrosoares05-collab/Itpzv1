<x-layouts.app title="Avaliações">
    <x-pagina-titulo titulo="Avaliações"
        subtitulo="Tabela consolidada por disciplina: Testes e Trabalhos (0–20)." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('avaliacoes.index') }}" class="filtros" data-filtros-avaliacoes>
                <div class="filtros-campo">
                    <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                    <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id" data-auto-submit>
                        <option value="">Todos os anos</option>
                        @foreach($anos as $ano)
                            <option value="{{ $ano->id }}" @selected($filtros['ano_lectivo_id'] == $ano->id)>{{ $ano->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="curso_id">Curso</label>
                    <select class="form-input" id="curso_id" name="curso_id" data-auto-submit>
                        <option value="">Todos os cursos</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}" @selected($filtros['curso_id'] == $curso->id)>
                                {{ $curso->codigo ? $curso->codigo.' — ' : '' }}{{ $curso->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="turma_id">Turma</label>
                    <select class="form-input" id="turma_id" name="turma_id" data-auto-submit>
                        @forelse($turmas as $t)
                            <option value="{{ $t->id }}" @selected($filtros['turma_id'] == $t->id)>
                                {{ $t->nome }}{{ $t->curso?->codigo ? ' — '.$t->curso->codigo : '' }}
                            </option>
                        @empty
                            <option value="">Sem turmas disponíveis</option>
                        @endforelse
                    </select>
                </div>
                <div class="filtros-campo filtros-campo--largo">
                    <label class="form-label" for="estudante_id">Estudante</label>
                    <select class="form-input" id="estudante_id" name="estudante_id" data-auto-submit @disabled($matriculas->isEmpty())>
                        @forelse($matriculas as $m)
                            <option value="{{ $m->estudante_id }}" @selected($filtros['estudante_id'] == $m->estudante_id)>
                                {{ $m->estudante?->numero_estudante }} — {{ $m->estudante?->nome_completo }}
                            </option>
                        @empty
                            <option value="">Sem estudantes matriculados</option>
                        @endforelse
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Aplicar filtros</button>
                </div>
            </form>
        </div>
    </div>

    @if(! $turma || ! $matricula)
        <div class="card">
            <div class="card-body" style="text-align:center; color:var(--texto-suave);">
                Seleccione um ano lectivo, curso, turma e estudante para consultar e lançar as notas.
            </div>
        </div>
    @else
        @php
            $podeEditar = auth()->user()?->hasAnyRole(['administrador', 'secretaria', 'professor']);
        @endphp

        <div class="card">
            <form method="POST" action="{{ route('avaliacoes.matriz.guardar') }}" id="form-matriz">
                @csrf
                <input type="hidden" name="ano_lectivo_id" value="{{ $turma->ano_lectivo_id }}">
                <input type="hidden" name="curso_id" value="{{ $turma->curso_id }}">
                <input type="hidden" name="turma_id" value="{{ $turma->id }}">
                <input type="hidden" name="estudante_id" value="{{ $matricula->estudante_id }}">

                <div class="card-header">
                    <div class="matriz-identificacao" style="margin-bottom:0;">
                        <div>
                            <h2>{{ $matricula->estudante?->nome_completo }}</h2>
                            <p>
                                {{ $matricula->estudante?->numero_estudante }}
                                &middot; {{ $turma->nome }}
                                @if($turma->curso?->nome) &middot; {{ $turma->curso->nome }} @endif
                                &middot; {{ $turma->anoLectivo?->nome }}
                            </p>
                        </div>
                        <div class="matriz-legenda">
                            <span class="matriz-legenda-item"><span class="badge badge-success">Aprovado</span> &ge; 10</span>
                            <span class="matriz-legenda-item"><span class="badge badge-danger">Reprovado</span> &lt; 10</span>
                            <span class="matriz-legenda-item"><span class="badge badge-neutral">Pendente</span> sem notas</span>
                        </div>
                    </div>
                    @if($podeEditar)
                        <button type="submit" class="btn btn-primary">Guardar Avaliações</button>
                    @endif
                </div>

                <div class="card-body card-body--tabela">
                    <table class="tabela tabela-matriz">
                        <thead>
                            <tr class="matriz-grupos">
                                <th class="col-disciplina" rowspan="2">Disciplina</th>
                                <th class="col-grupo col-grupo--testes" colspan="3">Testes</th>
                                <th class="col-grupo col-grupo--trabalhos" colspan="3">Trabalhos</th>
                                <th class="col-media" rowspan="2">Média Testes</th>
                                <th class="col-media" rowspan="2">Média Trabalhos</th>
                                <th class="col-final" rowspan="2">Classificação Final</th>
                                <th class="col-estado" rowspan="2">Estado</th>
                                <th class="col-acoes" rowspan="2">Acções</th>
                            </tr>
                            <tr class="matriz-slots">
                                @foreach($slots as $chave => $rotulo)
                                    <th class="col-nota {{ str_starts_with($chave, 'teste') ? 'col-nota--teste' : 'col-nota--trabalho' }}{{ $chave === 'trabalho_1' ? ' col-nota--inicio' : '' }}">{{ $rotulo }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($matriz as $linha)
                                @php
                                    $disciplina = $linha['disciplina'];
                                    $estado = $linha['estado'];
                                    $classeEstado = match ($estado) {
                                        'aprovado' => 'badge-success',
                                        'reprovado' => 'badge-danger',
                                        default => 'badge-neutral',
                                    };
                                    $rotuloEstado = match ($estado) {
                                        'aprovado' => 'Aprovado',
                                        'reprovado' => 'Reprovado',
                                        default => 'Pendente',
                                    };
                                    $mediaTestes = $linha['media_testes'] !== null
                                        ? number_format($linha['media_testes'], 1, ',', '.')
                                        : '—';
                                    $mediaTrabalhos = $linha['media_trabalhos'] !== null
                                        ? number_format($linha['media_trabalhos'], 1, ',', '.')
                                        : '—';
                                    $classificacao = $linha['classificacao'] !== null
                                        ? number_format($linha['classificacao'], 1, ',', '.')
                                        : '—';
                                @endphp
                                <tr data-disciplina="{{ $disciplina->id }}">
                                    <td class="col-disciplina">
                                        <span class="matriz-disciplina">{{ $disciplina->nome }}</span>
                                        @if($disciplina->codigo)
                                            <span class="matriz-disciplina-codigo">{{ $disciplina->codigo }}</span>
                                        @endif
                                    </td>
                                    @foreach($slots as $chave => $rotulo)
                                        @php $valor = $linha['valores'][$chave]; @endphp
                                        <td class="col-nota">
                                            <input
                                                type="number"
                                                min="0"
                                                max="20"
                                                step="0.1"
                                                inputmode="decimal"
                                                autocomplete="off"
                                                class="nota-input"
                                                name="notas[{{ $disciplina->id }}][{{ $chave }}]"
                                                data-tipo="{{ str_starts_with($chave, 'teste') ? 'teste' : 'trabalho' }}"
                                                value="{{ $valor !== null && $valor !== '' ? number_format((float) $valor, 2, '.', '') : '' }}"
                                                placeholder="—"
                                                aria-label="{{ $rotulo }} de {{ $disciplina->nome }}"
                                                @readonly(! $podeEditar)
                                            >
                                            <span class="nota-erro" data-erro></span>
                                        </td>
                                    @endforeach
                                    <td class="col-media">
                                        <span class="media-valor" data-media-testes>{{ $mediaTestes }}</span>
                                    </td>
                                    <td class="col-media">
                                        <span class="media-valor" data-media-trabalhos>{{ $mediaTrabalhos }}</span>
                                    </td>
                                    <td class="col-final">
                                        <span class="final-valor" data-classificacao>{{ $classificacao }}</span>
                                    </td>
                                    <td class="col-estado">
                                        <span class="badge {{ $classeEstado }}" data-estado>{{ $rotuloEstado }}</span>
                                    </td>
                                    <td class="col-acoes">
                                        <a href="{{ route('avaliacoes.registos', ['turma_id' => $turma->id, 'disciplina_id' => $disciplina->id]) }}"
                                           class="btn btn-sm btn-secondary" title="Histórico e observações da disciplina">
                                            Histórico
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($slots) + 6 }}" style="padding:18px 14px; color:var(--texto-suave); text-align:center;">
                                        Nenhuma disciplina associada a esta turma.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <p class="matriz-resumo">Deixe a célula em branco para remover a nota. Valores permitidos: 0 a 20.</p>
                    <div class="matriz-acoes-botoes">
                        <a href="{{ route('avaliacoes.registos') }}" class="btn btn-secondary">Avaliações registadas</a>
                        @if($podeEditar)
                            <button type="submit" class="btn btn-primary">Guardar Avaliações</button>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    @endif

    @push('scripts')
        <script src="{{ asset('assets/js/avaliacoes.js') }}" defer></script>
    @endpush
</x-layouts.app>
