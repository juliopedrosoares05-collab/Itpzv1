<x-layouts.app title="Auditoria">
    <x-pagina-titulo titulo="Auditoria" subtitulo="Histórico de criação, alteração e eliminação de registos auditáveis." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('acessos.auditoria.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="{{ $filtros['q'] }}" placeholder="Utilizador ou ID do registo">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="evento">Evento</label>
                    <select class="form-input" id="evento" name="evento">
                        <option value="">Todos</option>
                        @foreach($eventos as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected($filtros['evento'] === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="entidade">Entidade</label>
                    <select class="form-input" id="entidade" name="entidade">
                        <option value="">Todas</option>
                        @foreach($entidades as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected($filtros['entidade'] === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="data_inicio">De</label>
                    <input class="form-input" id="data_inicio" name="data_inicio" type="date" value="{{ $filtros['data_inicio'] }}">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="data_fim">Até</label>
                    <input class="form-input" id="data_fim" name="data_fim" type="date" value="{{ $filtros['data_fim'] }}">
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('acessos.auditoria.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: {{ $auditorias->total() }} registos</span>
        <a href="{{ route('acessos.auditoria.exportar', array_filter($filtros, fn ($v) => $v !== null && $v !== '')) }}" class="btn btn-secondary">Exportar CSV</a>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Utilizador</th>
                        <th>Entidade</th>
                        <th>Evento</th>
                        <th>Alterações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditorias as $auditoria)
                        @php
                            $classe = match ($auditoria->event) {
                                'created' => 'badge-success',
                                'updated' => 'badge-warning',
                                'deleted' => 'badge-danger',
                                default => 'badge-neutral',
                            };
                            $entidade = $entidades[$auditoria->auditable_type] ?? class_basename((string) $auditoria->auditable_type);
                            $alteracoes = $auditoria->alteracoes_resumo;
                        @endphp
                        <tr>
                            <td class="col-data">{{ $auditoria->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>{{ $auditoria->user?->nome ?? 'Sistema' }}</td>
                            <td style="white-space:nowrap;">{{ $entidade }} #{{ $auditoria->auditable_id }}</td>
                            <td>
                                <span class="badge {{ $classe }}">{{ $eventos[$auditoria->event] ?? $auditoria->event }}</span>
                            </td>
                            <td>
                                @if($alteracoes === [])
                                    <span class="form-hint" style="margin:0;">Sem campos alterados.</span>
                                @else
                                    <details class="auditoria-detalhe">
                                        <summary>{{ count($alteracoes) }} {{ count($alteracoes) === 1 ? 'campo alterado' : 'campos alterados' }}</summary>
                                        <table class="tabela tabela-auditoria">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Antes</th>
                                                    <th>Depois</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($alteracoes as $alteracao)
                                                    <tr>
                                                        <td class="campo">{{ $alteracao['campo'] }}</td>
                                                        <td class="antes">{{ $alteracao['antes'] }}</td>
                                                        <td class="depois">{{ $alteracao['depois'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:16px 14px; color:var(--texto-suave);">
                                Sem registos de auditoria para os filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($auditorias->hasPages())
            <div class="card-footer">{{ $auditorias->links() }}</div>
        @endif
    </div>
</x-layouts.app>
