<x-layouts.app title="Situação Financeira">
    <x-pagina-titulo titulo="Situação Financeira" subtitulo="Dívidas e mensalidades em atraso do estudante." />

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:12px; margin-bottom:16px;">
        <div class="card" style="border-left:4px solid var(--aviso-t);">
            <div class="card-body">
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Total em dívida (pendente)</p>
                <p style="margin:6px 0 0; font-size:22px; font-weight:700; color:var(--texto);">{{ number_format($totalPendente / 100, 2, ',', '.') }} MT</p>
            </div>
        </div>
        <div class="card" style="border-left:4px solid var(--erro-t);">
            <div class="card-body">
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Total em atraso</p>
                <p style="margin:6px 0 0; font-size:22px; font-weight:700; color:var(--erro-t);">{{ number_format($totalAtrasado / 100, 2, ',', '.') }} MT</p>
            </div>
        </div>
        <div class="card" style="border-left:4px solid var(--verde);">
            <div class="card-body">
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Mensalidades/cobranças atrasadas</p>
                <p style="margin:6px 0 0; font-size:22px; font-weight:700; color:var(--texto);">{{ $qtdAtrasadas }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Referência</th>
                        <th style="text-align:left; padding:10px 12px;">Descrição</th>
                        <th style="text-align:left; padding:10px 12px;">Período</th>
                        <th style="text-align:left; padding:10px 12px;">Valor</th>
                        <th style="text-align:left; padding:10px 12px;">Vencimento</th>
                        <th style="text-align:left; padding:10px 12px;">Situação</th>
                        <th style="text-align:left; padding:10px 12px;">Ficha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cobrancas as $c)
                        @php
                            $atrasada = $c->data_vencimento && $c->data_vencimento->toDateString() < now()->toDateString();
                        @endphp
                        <tr>
                            <td style="padding:10px 12px; font-weight:700;">{{ $c->referencia }}</td>
                            <td style="padding:10px 12px;">{{ $c->tipoEmolumento?->nome ?? $c->descricao }}</td>
                            <td style="padding:10px 12px;">{{ $c->periodo_referencia ?: '-' }}</td>
                            <td class="col-num" style="padding:10px 12px;">{{ $c->valorFormatado() }}</td>
                            <td style="padding:10px 12px;">{{ optional($c->data_vencimento)->format('d/m/Y') ?: '-' }}</td>
                            <td style="padding:10px 12px;">
                                @if($atrasada)
                                    <span class="badge badge-danger">Atrasada</span>
                                @else
                                    <span class="badge badge-warning">Pendente</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px;">
                                <a href="{{ route('portal.cobrancas.ficha', $c) }}" class="btn btn-secondary btn-sm">Ficha</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:16px 12px; color:var(--texto-suave);">Não tem dívidas pendentes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
