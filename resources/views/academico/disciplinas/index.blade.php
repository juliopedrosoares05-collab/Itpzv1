<x-layouts.app title="Disciplinas">
    <x-pagina-titulo titulo="Disciplinas" subtitulo="Catálogo de disciplinas." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('disciplinas.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome ou código">
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Pesquisar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes" style="justify-content:flex-end;">
        <a href="{{ route('disciplinas.create') }}" class="btn btn-primary">Nova disciplina</a>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Código</th>
                        <th style="text-align:left; padding:10px 12px;">Nome</th>
                        <th style="text-align:left; padding:10px 12px;">Carga horária</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($disciplinas as $disciplina)
                        <tr>
                            <td style="padding:10px 12px;">{{ $disciplina->codigo ?: '-' }}</td>
                            <td style="padding:10px 12px; font-weight:600;">{{ $disciplina->nome }}</td>
                            <td style="padding:10px 12px;">{{ $disciplina->carga_horaria ? $disciplina->carga_horaria . ' h' : '-' }}</td>
                            <td style="padding:10px 12px;">
                                @if($disciplina->activo)
                                    <span class="badge badge-success">Activa</span>
                                @else
                                    <span class="badge badge-danger">Inactiva</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('disciplinas.edit', $disciplina) }}" class="btn btn-secondary btn-sm">Editar</a>
                                <form method="POST" action="{{ route('disciplinas.estado', $disciplina) }}" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-secondary btn-sm">{{ $disciplina->activo ? 'Desactivar' : 'Activar' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="padding:16px 12px; color:var(--texto-suave);">Nenhuma disciplina registada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($disciplinas->hasPages())
            <div class="card-footer">{{ $disciplinas->links() }}</div>
        @endif
    </div>
</x-layouts.app>
