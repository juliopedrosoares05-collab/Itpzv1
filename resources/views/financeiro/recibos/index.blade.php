<x-layouts.app title="Recibos">
    <x-pagina-titulo titulo="Recibos" subtitulo="Comprovativos emitidos após confirmação de pagamento." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('financeiro.recibos.index') }}" class="filtros">
                <div class="filtros-campo filtros-campo--largo">
                    <label class="form-label" for="q">Pesquisar (nº recibo, estudante)</label>
                    <input class="form-input" id="q" name="q" value="{{ request('q') }}" placeholder="Ex.: REC-2026-000001">
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('financeiro.recibos.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nº recibo</th>
                        <th>Estudante</th>
                        <th>Emolumento</th>
                        <th class="col-num">Valor</th>
                        <th class="col-data">Emitido em</th>
                        <th class="texto-direita">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recibos as $recibo)
                        <tr>
                            <td style="font-weight:700;">{{ $recibo->numero_recibo }}</td>
                            <td>{{ $recibo->cobranca?->estudante?->nome_completo ?? '—' }}</td>
                            <td>{{ $recibo->cobranca?->tipoEmolumento?->nome ?? $recibo->cobranca?->descricao ?? '—' }}</td>
                            <td class="col-num">{{ $recibo->valorFormatado() }}</td>
                            <td class="col-data">{{ $recibo->emitido_em?->format('d/m/Y H:i') }}</td>
                            <td class="texto-direita" style="white-space:nowrap;">
                                <a href="{{ route('financeiro.recibos.show', $recibo) }}" class="btn btn-secondary btn-sm">Ver</a>
                                <a href="{{ route('financeiro.recibos.download', $recibo) }}" class="btn btn-primary btn-sm">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:16px 14px; color:var(--texto-suave);">Nenhum recibo emitido.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($recibos->hasPages())
            <div class="card-footer">{{ $recibos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
