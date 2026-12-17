<x-layouts.app title="Matrículas">
    <x-pagina-titulo titulo="Matrículas" subtitulo="Gestão de matrículas dos estudantes por ano lectivo." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('matriculas.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Estudante</label>
                    <input class="form-input" id="q" name="q" value="{{ request('q') }}" placeholder="Nome ou nº">
                </div>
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
                            <option value="{{ $curso->id }}" @selected(request('curso_id') == $curso->id)>{{ $curso->codigo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="estado">Estado</label>
                    <select class="form-input" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="matriculado" @selected(request('estado')==='matriculado')>Matriculado</option>
                        <option value="anulada" @selected(request('estado')==='anulada')>Anulada</option>
                        <option value="concluida" @selected(request('estado')==='concluida')>Concluída</option>
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('matriculas.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
        <div class="pagina-acoes" style="justify-content:flex-end;">
            <a href="{{ route('matriculas.create') }}" class="btn btn-primary">Nova matrícula</a>
        </div>
    @endif

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Nº matrícula</th>
                        <th style="text-align:left; padding:10px 12px;">Estudante</th>
                        <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                        <th style="text-align:left; padding:10px 12px;">Curso/Nível</th>
                        <th style="text-align:left; padding:10px 12px;">Turma</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matriculas as $matricula)
                        <tr>
                            <td style="padding:10px 12px; font-weight:600;">{{ $matricula->numero_matricula }}</td>
                            <td style="padding:10px 12px;">{{ $matricula->estudante?->nome_completo ?? '-' }}<div style="color:var(--texto-suave); font-size:12px;">{{ $matricula->estudante?->numero_estudante }}</div></td>
                            <td style="padding:10px 12px;">{{ $matricula->anoLectivo?->nome ?? '-' }}</td>
                            <td style="padding:10px 12px;">{{ $matricula->curso?->codigo ?? '-' }} / {{ $matricula->nivel?->nome ?? '-' }}</td>
                            <td style="padding:10px 12px;">{{ $matricula->turma?->codigo ?? '-' }}</td>
                            <td style="padding:10px 12px;">
                                @if($matricula->estado === 'matriculado')
                                    <span class="badge badge-success">Matriculado</span>
                                @elseif($matricula->estado === 'concluida')
                                    <span class="badge badge-info">Concluída</span>
                                @else
                                    <span class="badge badge-danger">Anulada</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-secondary btn-sm">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="padding:16px 12px; color:var(--texto-suave);">Nenhuma matrícula registada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($matriculas->hasPages())
            <div class="card-footer">{{ $matriculas->links() }}</div>
        @endif
    </div>
</x-layouts.app>
