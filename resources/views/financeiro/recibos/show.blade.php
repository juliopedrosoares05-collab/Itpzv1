<x-layouts.app title="Recibo {{ $recibo->numero_recibo }}">
    <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:16px;">
        <x-pagina-titulo titulo="Recibo {{ $recibo->numero_recibo }}" subtitulo="Comprovativo de pagamento." />
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('financeiro.recibos.download', $recibo) }}" class="btn btn-primary">Descarregar PDF</a>
            <a href="{{ route('financeiro.recibos.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>

    <div class="card"><div class="card-body">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px;">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nº do recibo</p><p style="margin:4px 0 0; font-weight:700;">{{ $recibo->numero_recibo }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emitido em</p><p style="margin:4px 0 0;">{{ $recibo->emitido_em?->format('d/m/Y H:i') }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emitido por</p><p style="margin:4px 0 0;">{{ $recibo->emitidoPor?->name ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Valor pago</p><p style="margin:4px 0 0; font-weight:700; font-size:18px;">{{ $recibo->valorFormatado() }}</p></div>

            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estudante</p><p style="margin:4px 0 0;">{{ $recibo->cobranca?->estudante?->nome_completo ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nº estudante</p><p style="margin:4px 0 0;">{{ $recibo->cobranca?->estudante?->numero_estudante ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emolumento</p><p style="margin:4px 0 0;">{{ $recibo->cobranca?->tipoEmolumento?->nome ?? $recibo->cobranca?->descricao ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Referência da cobrança</p><p style="margin:4px 0 0; font-weight:600;">{{ $recibo->cobranca?->referencia ?? '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Período de referência</p><p style="margin:4px 0 0;">{{ $recibo->cobranca?->periodo_referencia ?: '-' }}</p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0;">{{ $recibo->cobranca?->anoLectivo?->nome ?? '-' }}</p></div>
        </div>

        @if($recibo->observacao)
            <p style="margin:16px 0 0; color:var(--texto-suave); font-size:13px;"><strong style="color:var(--texto);">Observação:</strong> {{ $recibo->observacao }}</p>
        @endif

        @if($recibo->cobranca)
            <div style="margin-top:16px;">
                <a href="{{ route('financeiro.cobrancas.show', $recibo->cobranca) }}" class="btn btn-secondary btn-sm">Ver cobrança</a>
            </div>
        @endif
    </div></div>
</x-layouts.app>
