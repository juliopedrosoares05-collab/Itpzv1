<x-layouts.app title="Cobranças">
    <x-pagina-titulo titulo="Cobranças / Referências" subtitulo="Gestão de cobranças e referências de pagamento." />
    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('financeiro.cobrancas.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisa</label>
                    <input class="form-input" id="q" name="q" value="{{ request('q') }}" placeholder="Referência ou estudante">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="estado">Estado</label>
                    <select class="form-input" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="pendente" @selected(request('estado')==='pendente')>Pendente</option>
                        <option value="paga" @selected(request('estado')==='paga')>Paga</option>
                        <option value="cancelada" @selected(request('estado')==='cancelada')>Cancelada</option>
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="tipo_emolumento_id">Emolumento</label>
                    <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id">
                        <option value="">Todos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @selected(request('tipo_emolumento_id') == $tipo->id)>{{ $tipo->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('financeiro.cobrancas.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    @if(auth()->user()?->hasAnyRole(['administrador','tesouraria','secretaria']))
        <div class="pagina-acoes" style="justify-content:flex-end;">
            <a href="{{ route('financeiro.cobrancas.create') }}" class="btn btn-primary">Nova cobrança</a>
        </div>
    @endif
    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">Referência</th>
                <th style="text-align:left; padding:10px 12px;">Estudante</th>
                <th style="text-align:left; padding:10px 12px;">Emolumento</th>
                <th style="text-align:left; padding:10px 12px;">Período</th>
                <th style="text-align:left; padding:10px 12px;">Valor</th>
                <th style="text-align:left; padding:10px 12px;">Estado</th>
                <th style="text-align:left; padding:10px 12px;">Acções</th>
            </tr></thead>
            <tbody>
                @forelse($cobrancas as $c)
                    <tr>
                        <td style="padding:10px 12px; font-weight:600;">{{ $c->referencia }}</td>
                        <td style="padding:10px 12px;">{{ $c->estudante?->nome_completo ?? '-' }}<div style="color:var(--texto-suave); font-size:12px;">{{ $c->estudante?->numero_estudante }}</div></td>
                        <td style="padding:10px 12px;">{{ $c->tipoEmolumento?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $c->periodo_referencia ?: '-' }}</td>
                        <td class="col-num">{{ $c->valorFormatado() }}</td>
                        <td style="padding:10px 12px;">
                            @if($c->estado === 'paga')<span class="badge badge-success">Paga</span>
                            @elseif($c->estado === 'cancelada')<span class="badge badge-danger">Cancelada</span>
                            @else<span class="badge badge-warning">Pendente</span>@endif
                        </td>
                        <td style="padding:10px 12px;"><a href="{{ route('financeiro.cobrancas.show', $c) }}" class="btn btn-secondary btn-sm">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:16px 12px; color:var(--texto-suave);">Nenhuma cobrança registada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($cobrancas->hasPages())<div class="card-footer">{{ $cobrancas->links() }}</div>@endif
    </div>
</x-layouts.app>
