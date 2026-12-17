<x-layouts.app title="Relatórios financeiros">
    <x-pagina-titulo titulo="Relatórios financeiros" subtitulo="Resumo de cobranças por estado, tipo de emolumento e período." />

    <div class="card" style="margin-bottom:16px;"><div class="card-body">
        <form method="GET" action="{{ route('financeiro.relatorios.index') }}" class="filtros">
            <div class="filtros-campo">
                <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id">
                    <option value="">Todos</option>
                    @foreach($anos as $ano)
                        <option value="{{ $ano->id }}" @selected((string) $filtros['ano_lectivo_id'] === (string) $ano->id)>{{ $ano->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="tipo_emolumento_id">Tipo de emolumento</label>
                <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id">
                    <option value="">Todos</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}" @selected((string) $filtros['tipo_emolumento_id'] === (string) $tipo->id)>{{ $tipo->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="periodo_referencia">Período (AAAA-MM)</label>
                <input class="form-input" id="periodo_referencia" name="periodo_referencia" value="{{ $filtros['periodo_referencia'] }}" placeholder="2026-03" maxlength="7">
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="estado">Estado</label>
                <select class="form-input" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="pendente" @selected($filtros['estado'] === 'pendente')>Pendente</option>
                    <option value="paga" @selected($filtros['estado'] === 'paga')>Paga</option>
                    <option value="cancelada" @selected($filtros['estado'] === 'cancelada')>Cancelada</option>
                </select>
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="data_inicio">Registado de</label>
                <input class="form-input" id="data_inicio" name="data_inicio" type="date" value="{{ $filtros['data_inicio'] }}">
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="data_fim">Registado até</label>
                <input class="form-input" id="data_fim" name="data_fim" type="date" value="{{ $filtros['data_fim'] }}">
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="agrupar">Agrupar por</label>
                <select class="form-input" id="agrupar" name="agrupar">
                    <option value="tipo" @selected($filtros['agrupar'] === 'tipo')>Tipo de emolumento</option>
                    <option value="periodo" @selected($filtros['agrupar'] === 'periodo')>Período de referência</option>
                </select>
            </div>
            <div class="filtros-acoes">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('financeiro.relatorios.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </form>
        <div style="margin-top:12px;">
            <a href="{{ route('financeiro.relatorios.exportar', array_filter($filtros, fn ($v) => $v !== null && $v !== '')) }}" class="btn btn-secondary">Exportar CSV</a>
        </div>
    </div></div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; margin-bottom:16px;">
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Cobranças</p>
            <p style="margin:6px 0 0; font-size:22px; font-weight:700;">{{ $totais['quantidade'] }}</p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Pendente</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700; color:var(--aviso-t);">{{ $totais['pendente'] }}</p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Pago</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700; color:var(--verde-600);">{{ $totais['paga'] }}</p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Cancelado</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700; color:var(--erro-t);">{{ $totais['cancelada'] }}</p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Total emitido</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700;">{{ $totais['total'] }}</p>
        </div></div>
    </div>

    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">{{ $filtros['agrupar'] === 'periodo' ? 'Período' : 'Tipo de emolumento' }}</th>
                <th style="text-align:left; padding:10px 12px;">Quantidade</th>
                <th style="text-align:left; padding:10px 12px;">Pendente</th>
                <th style="text-align:left; padding:10px 12px;">Pago</th>
                <th style="text-align:left; padding:10px 12px;">Cancelado</th>
                <th style="text-align:left; padding:10px 12px;">Total</th>
            </tr></thead>
            <tbody>
                @forelse($grupos as $grupo)
                    <tr>
                        <td style="padding:10px 12px; font-weight:600;">{{ $grupo['rotulo'] }}</td>
                        <td style="padding:10px 12px;">{{ $grupo['quantidade'] }}</td>
                        <td style="padding:10px 12px;">{{ $grupo['pendente'] }}</td>
                        <td style="padding:10px 12px;">{{ $grupo['paga'] }}</td>
                        <td style="padding:10px 12px;">{{ $grupo['cancelada'] }}</td>
                        <td style="padding:10px 12px; font-weight:700;">{{ $grupo['total'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Sem cobranças para os filtros seleccionados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div></div>
</x-layouts.app>
