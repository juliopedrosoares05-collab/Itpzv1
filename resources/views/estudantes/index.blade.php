<x-layouts.app title="Estudantes">
    <x-pagina-titulo titulo="Estudantes" subtitulo="Gestão de estudantes do instituto." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('estudantes.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome, nº ou BI">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="curso_id">Curso</label>
                    <select class="form-input" id="curso_id" name="curso_id">
                        <option value="">Todos</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}" @selected((string)$cursoId === (string)$curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="estado">Estado</label>
                    <select class="form-input" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="activo" @selected($estado==='activo')>Activo</option>
                        <option value="inactivo" @selected($estado==='inactivo')>Inactivo</option>
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('estudantes.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: {{ $estudantes->total() }}</span>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('estudantes.create') }}" class="btn btn-primary">Registar estudante</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Nº Estudante</th>
                        <th style="text-align:left; padding:10px 12px;">Nome</th>
                        <th style="text-align:left; padding:10px 12px;">Curso</th>
                        <th style="text-align:left; padding:10px 12px;">Ano</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($estudantes as $estudante)
                        <tr>
                            <td style="padding:10px 12px; white-space:nowrap;">{{ $estudante->numero_estudante }}</td>
                            <td style="padding:10px 12px;">{{ $estudante->nome_completo }}</td>
                            <td style="padding:10px 12px;">{{ $estudante->curso?->codigo }}</td>
                            <td style="padding:10px 12px;">{{ $estudante->ano_ingresso }}</td>
                            <td style="padding:10px 12px;">
                                @if($estudante->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('estudantes.show', $estudante) }}" class="btn btn-secondary btn-sm">Ver</a>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <a href="{{ route('estudantes.edit', $estudante) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Nenhum estudante encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($estudantes->hasPages())
            <div class="card-footer">{{ $estudantes->links() }}</div>
        @endif
    </div>
</x-layouts.app>
