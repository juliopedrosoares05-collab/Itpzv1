<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Recibo <?php echo e($recibo->numero_recibo); ?></title>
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
        <p class="inst"><?php echo e($instituto['nome'] ?? 'Instituto'); ?></p>
        <p class="sub"><?php echo e($instituto['provincia'] ?? ''); ?> · Moçambique</p>
    </div>

    <p class="titulo">RECIBO DE PAGAMENTO</p>
    <p class="meta">Nº <strong><?php echo e($recibo->numero_recibo); ?></strong> · Emitido em <?php echo e($recibo->emitido_em?->format('d/m/Y H:i')); ?></p>

    <div class="box">
        <table class="grid">
            <tr>
                <td style="width:50%;">
                    <span class="label">Estudante</span>
                    <strong><?php echo e($recibo->cobranca?->estudante?->nome_completo ?? '-'); ?></strong>
                </td>
                <td style="width:50%;">
                    <span class="label">Nº de estudante</span>
                    <strong><?php echo e($recibo->cobranca?->estudante?->numero_estudante ?? '-'); ?></strong>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Emolumento</span>
                    <?php echo e($recibo->cobranca?->tipoEmolumento?->nome ?? $recibo->cobranca?->descricao ?? '-'); ?>

                </td>
                <td>
                    <span class="label">Referência da cobrança</span>
                    <?php echo e($recibo->cobranca?->referencia ?? '-'); ?>

                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Período de referência</span>
                    <?php echo e($recibo->cobranca?->periodo_referencia ?: '-'); ?>

                </td>
                <td>
                    <span class="label">Ano lectivo</span>
                    <?php echo e($recibo->cobranca?->anoLectivo?->nome ?? '-'); ?>

                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Método de pagamento</span>
                    <?php echo e($recibo->cobranca?->metodo_pagamento ?: '-'); ?>

                </td>
                <td>
                    <span class="label">Valor pago</span>
                    <span class="valor"><?php echo e($recibo->valorFormatado()); ?></span>
                </td>
            </tr>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recibo->observacao): ?>
        <p><span class="label">Observação</span><?php echo e($recibo->observacao); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="assin">
        <div class="linha">Tesouraria / <?php echo e($instituto['sigla'] ?? ''); ?></div>
    </div>

    <div class="rodape">
        Documento emitido pelo sistema de gestão escolar. Recibo nº <?php echo e($recibo->numero_recibo); ?>. Valor: <?php echo e($recibo->valorFormatado()); ?>.
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/financeiro/recibos/pdf.blade.php ENDPATH**/ ?>