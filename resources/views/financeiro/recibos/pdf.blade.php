<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Recibo {{ $recibo->numero_recibo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: rgb(31,41,51); margin: 28px; }
        .topo { border-bottom: 2px solid rgb(15,42,68); padding-bottom: 12px; margin-bottom: 16px; }
        .inst { font-size: 16px; font-weight: bold; color: rgb(15,42,68); margin: 0; }
        .sub { margin: 4px 0 0; color: rgb(75,85,99); }
        .titulo { font-size: 18px; font-weight: bold; margin: 18px 0 6px; color: rgb(15,42,68); }
        .meta { margin: 0 0 14px; color: rgb(75,85,99); }
        .box { border: 1px solid rgb(203,213,224); border-radius: 6px; padding: 12px; margin-bottom: 14px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid td { padding: 6px 4px; vertical-align: top; }
        .label { color: rgb(75,85,99); font-size: 11px; display:block; margin-bottom:2px; }
        .valor { font-weight: bold; font-size: 16px; color: rgb(21,93,52); }
        .rodape { margin-top: 28px; font-size: 10px; color: rgb(107,114,128); border-top: 1px solid rgb(203,213,224); padding-top: 10px; }
        .assin { margin-top: 36px; }
        .linha { border-top: 1px solid rgb(107,114,128); width: 260px; margin-top: 40px; padding-top: 4px; color: rgb(75,85,99); font-size: 11px; }
    </style>
</head>
<body>
    <div class="topo">
        <p class="inst">{{ $instituto['nome'] ?? 'Instituto' }}</p>
        <p class="sub">{{ $instituto['provincia'] ?? '' }} · Moçambique</p>
    </div>

    <p class="titulo">RECIBO DE PAGAMENTO</p>
    <p class="meta">Nº <strong>{{ $recibo->numero_recibo }}</strong> · Emitido em {{ $recibo->emitido_em?->format('d/m/Y H:i') }}</p>

    <div class="box">
        <table class="grid">
            <tr>
                <td style="width:50%;">
                    <span class="label">Estudante</span>
                    <strong>{{ $recibo->cobranca?->estudante?->nome_completo ?? '-' }}</strong>
                </td>
                <td style="width:50%;">
                    <span class="label">Nº de estudante</span>
                    <strong>{{ $recibo->cobranca?->estudante?->numero_estudante ?? '-' }}</strong>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Emolumento</span>
                    {{ $recibo->cobranca?->tipoEmolumento?->nome ?? $recibo->cobranca?->descricao ?? '-' }}
                </td>
                <td>
                    <span class="label">Referência da cobrança</span>
                    {{ $recibo->cobranca?->referencia ?? '-' }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Período de referência</span>
                    {{ $recibo->cobranca?->periodo_referencia ?: '-' }}
                </td>
                <td>
                    <span class="label">Ano lectivo</span>
                    {{ $recibo->cobranca?->anoLectivo?->nome ?? '-' }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Método de pagamento</span>
                    {{ $recibo->cobranca?->metodo_pagamento ?: '-' }}
                </td>
                <td>
                    <span class="label">Valor pago</span>
                    <span class="valor">{{ $recibo->valorFormatado() }}</span>
                </td>
            </tr>
        </table>
    </div>

    @if($recibo->observacao)
        <p><span class="label">Observação</span>{{ $recibo->observacao }}</p>
    @endif

    <div class="assin">
        <div class="linha">Tesouraria / {{ $instituto['sigla'] ?? '' }}</div>
    </div>

    <div class="rodape">
        Documento emitido pelo sistema de gestão escolar. Recibo nº {{ $recibo->numero_recibo }}. Valor: {{ $recibo->valorFormatado() }}.
    </div>
</body>
</html>
