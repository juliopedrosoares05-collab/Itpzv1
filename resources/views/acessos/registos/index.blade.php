<x-layouts.app :title="$titulo">
    <x-pagina-titulo :titulo="$titulo" :subtitulo="$subtitulo" />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ $mostraUtilizador ? route('acessos.registos.index') : route('acessos.meus') }}" class="filtros">
                <div class="filtros-campo filtros-campo--largo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="{{ $filtros['q'] }}" placeholder="{{ $mostraUtilizador ? 'Nome, utilizador ou IP' : 'IP' }}">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="acao">Evento</label>
                    <select class="form-input" id="acao" name="acao">
                        <option value="">Todos</option>
                        @foreach($acoes as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected($filtros['acao'] === $valor)>{{ $rotulo }}</option>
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
                    <a href="{{ $mostraUtilizador ? route('acessos.registos.index') : route('acessos.meus') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: {{ $registos->total() }} registos</span>
        @if($mostraUtilizador)
            <a href="{{ route('acessos.registos.exportar', array_filter($filtros, fn ($v) => $v !== null && $v !== '')) }}" class="btn btn-secondary">Exportar CSV</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Quando</th>
                        @if($mostraUtilizador)<th>Utilizador</th>@endif
                        <th>Evento</th>
                        <th>IP</th>
                        <th>Navegador</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registos as $registo)
                        @php
                            $classe = match (true) {
                                in_array($registo->acao, ['login_sucesso'], true) => 'badge-success',
                                in_array($registo->acao, ['login_falha', '2fa_falha'], true) => 'badge-danger',
                                default => 'badge-neutral',
                            };
                        @endphp
                        <tr>
                            <td class="col-data">{{ $registo->criado_em?->format('d/m/Y H:i') ?? '—' }}</td>
                            @if($mostraUtilizador)
                                <td>{{ $registo->utilizador?->nome ?? $registo->utilizador_nome ?? '—' }}</td>
                            @endif
                            <td>
                                <span class="badge {{ $classe }}">{{ $registo->acaoLabel() }}</span>
                            </td>
                            <td style="white-space:nowrap;">{{ $registo->ip ?? '—' }}</td>
                            <td class="form-hint" style="margin:0;" title="{{ $registo->agente_utilizador }}">
                                {{ $registo->agente_utilizador ? \Illuminate\Support\Str::limit($registo->agente_utilizador, 60) : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $mostraUtilizador ? 5 : 4 }}" style="padding:16px 14px; color:var(--texto-suave);">
                                Sem registos para os filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($registos->hasPages())
            <div class="card-footer">{{ $registos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
