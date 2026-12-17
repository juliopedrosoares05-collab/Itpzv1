<x-layouts.app title="Turmas">
    <x-pagina-titulo titulo="Turmas" subtitulo="Gestão de turmas por ano lectivo, curso e nível." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('turmas.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                    <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id">
                        <option value="">Todos</option>
                        @foreach($anos as $ano)
                            <option value="{{ $ano->id }}" @selected(request('ano_lectivo_id') == $ano->id)>{{ $ano->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="curso_id">Curso</label>
                    <select class="form-input" id="curso_id" name="curso_id">
                        <option value="">Todos</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}" @selected(request('curso_id') == $curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
        <div class="pagina-acoes" style="justify-content:flex-end;">
            <a href="{{ route('turmas.create') }}" class="btn btn-primary">Nova turma</a>
        </div>
    @endif

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Código</th>
                        <th style="text-align:left; padding:10px 12px;">Turma</th>
                        <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                        <th style="text-align:left; padding:10px 12px;">Curso / Nível</th>
                        <th style="text-align:left; padding:10px 12px;">Turno</th>
                        <th style="text-align:left; padding:10px 12px;">Atribuições</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($turmas as $turma)
                        <tr>
                            <td style="padding:10px 12px; font-weight:600;">{{ $turma->codigo }}</td>
                            <td style="padding:10px 12px;">{{ $turma->nome }}</td>
                            <td style="padding:10px 12px;">{{ $turma->anoLectivo?->nome ?? '-' }}</td>
                            <td style="padding:10px 12px;">{{ $turma->curso?->codigo ?? '-' }} / {{ $turma->nivel?->nome ?? '-' }}</td>
                            <td style="padding:10px 12px;">{{ $turma->turno ?: '-' }}</td>
                            <td style="padding:10px 12px;">{{ $turma->atribuicoes_count }}</td>
                            <td style="padding:10px 12px;">
                                @if($turma->activo)
                                    <span class="badge badge-success">Activa</span>
                                @else
                                    <span class="badge badge-danger">Inactiva</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('turmas.show', $turma) }}" class="btn btn-secondary btn-sm">Ver</a>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="padding:16px 12px; color:var(--texto-suave);">Nenhuma turma registada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($turmas->hasPages())
            <div class="card-footer">{{ $turmas->links() }}</div>
        @endif
    </div>
</x-layouts.app>
