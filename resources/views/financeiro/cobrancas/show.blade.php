<x-layouts.app title="Cobrança {{ $cobranca->referencia }}">
    <x-pagina-titulo titulo="Cobrança" subtitulo="Detalhes da cobrança/referência." />
    <div style="margin-bottom:12px;"><a href="{{ route('financeiro.cobrancas.index') }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card" style="margin-bottom:16px;"><div class="card-body">
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Referência</p><p style="margin:4px 0 0; font-weight:700;">{{ $cobranca->referencia }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                <p style="margin:4px 0 0;">@if($cobranca->estado==='paga')<span class="badge badge-success">Paga</span>@elseif($cobranca->estado==='cancelada')<span class="badge badge-danger">Cancelada</span>@else<span class="badge badge-warning">Pendente</span>@endif</p>
            </div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Valor</p><p style="margin:4px 0 0; font-weight:700;">{{ $cobranca->valorFormatado() }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Vencimento</p><p style="margin:4px 0 0;">{{ optional($cobranca->data_vencimento)->format('d/m/Y') ?: '-' }}</p></div>
        </div>
        <hr style="margin:16px 0; border:none; border-top:1px solid var(--borda);">
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estudante</p><p style="margin:4px 0 0; font-weight:600;">{{ $cobranca->estudante?->nome_completo ?? '-' }}</p><p style="margin:2px 0 0; color:var(--texto-suave); font-size:13px;">{{ $cobranca->estudante?->numero_estudante }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emolumento</p><p style="margin:4px 0 0;">{{ $cobranca->tipoEmolumento?->nome ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Descrição</p><p style="margin:4px 0 0;">{{ $cobranca->descricao }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Matrícula</p><p style="margin:4px 0 0;">{{ $cobranca->matricula?->numero_matricula ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Período de referência</p><p style="margin:4px 0 0;">{{ $cobranca->periodo_referencia ?: '-' }}</p></div>
        </div>
        @if($cobranca->pago_em)
            <p style="margin:16px 0 0; color:var(--texto-suave); font-size:13px;">Pago em: {{ $cobranca->pago_em->format('d/m/Y H:i') }} | Método: {{ $cobranca->metodo_pagamento ?: '-' }} | Confirmado por: {{ $cobranca->confirmadoPor?->nome ?? '-' }}</p>
        @endif
        @if($cobranca->observacao)
            <p style="margin:8px 0 0; color:var(--texto-suave); font-size:13px;">Observação: {{ $cobranca->observacao }}</p>
        @endif

        @if($cobranca->recibo)
            <div class="alert alert-success" style="margin-top:16px;">
                <div>
                    <strong>Recibo emitido:</strong> {{ $cobranca->recibo->numero_recibo }} ({{ $cobranca->recibo->emitido_em?->format('d/m/Y H:i') }})
                    <div style="margin-top:8px; display:flex; gap:8px; flex-wrap:wrap;">
                        <a href="{{ route('financeiro.recibos.show', $cobranca->recibo) }}" class="btn btn-secondary btn-sm">Ver recibo</a>
                        <a href="{{ route('financeiro.recibos.download', $cobranca->recibo) }}" class="btn btn-primary btn-sm">Descarregar recibo (PDF)</a>
                    </div>
                </div>
            </div>
        @endif

        @if($cobranca->estado === 'pendente' && auth()->user()?->hasAnyRole(['administrador','tesouraria']))
            <hr style="margin:16px 0; border:none; border-top:1px solid var(--borda);">
            <h3 style="margin:0 0 10px; font-size:15px; color:var(--texto);">Confirmar pagamento</h3>
            <form method="POST" action="{{ route('financeiro.cobrancas.confirmar', $cobranca) }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
                @csrf @method('PATCH')
                <div>
                    <label class="form-label" for="metodo_pagamento">Método</label>
                    <select class="form-input" id="metodo_pagamento" name="metodo_pagamento">
                        <option value="">Seleccionar...</option>
                        <option value="numerario">Numerário</option>
                        <option value="transferencia">Transferência</option>
                        <option value="deposito">Depósito</option>
                        <option value="mpesa">M-Pesa</option>
                        <option value="emola">E-mola</option>
                        <option value="outro">Outro</option>
                    </select>
                </div>
                <div style="flex:1; min-width:220px;">
                    <label class="form-label" for="observacao">Observação</label>
                    <input class="form-input" id="observacao" name="observacao" maxlength="500">
                </div>
                <button type="submit" class="btn btn-primary">Confirmar pagamento</button>
            </form>
            <form method="POST" action="{{ route('financeiro.cobrancas.cancelar', $cobranca) }}" style="margin-top:10px;" onsubmit="return confirm('Cancelar esta cobrança?');">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-secondary">Cancelar cobrança</button>
            </form>
        @endif
    </div></div>
</x-layouts.app>
