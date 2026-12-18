<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'titulo' => '',
    'registroRotulo' => 'Registo nº',
    'registro' => '-',
    'emitidoEm' => null,
    'pagamentoTitulo' => 'Detalhes para pagamento',
    'pag' => [],
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'titulo' => '',
    'registroRotulo' => 'Registo nº',
    'registro' => '-',
    'emitidoEm' => null,
    'pagamentoTitulo' => 'Detalhes para pagamento',
    'pag' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title><?php echo e($titulo); ?> - <?php echo e($registro); ?></title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color: rgb(15,31,26); font-size: 11px; margin: 0; padding: 0; }
        .topo { width: 100%; border-bottom: 1px solid rgb(207,224,216); padding-bottom: 10px; margin-bottom: 10px; }
        .topo td { vertical-align: top; }
        .logo { width: 62px; height: 62px; }
        .inst-nome { font-size: 15px; font-weight: bold; margin: 0; line-height: 1.2; }
        .inst-sub { font-size: 15px; font-weight: bold; margin: 2px 0 0 0; line-height: 1.2; }
        .inst-dir { font-size: 10px; line-height: 1.5; text-align: left; }
        .titulo { text-align: center; margin: 14px 0 10px 0; font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .secao { margin: 10px 0 6px 0; font-size: 11px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid rgb(207,224,216); padding: 6px 7px; font-size: 10.5px; }
        th { background: rgb(246,250,248); font-weight: bold; text-align: left; }
        .center { text-align: center; }
        .right { text-align: right; }
        .no-border td { border: none; padding: 2px 0; }
        .muted { color: rgb(62,92,82); }
        .mt { margin-top: 10px; }
        .extenso { margin: 8px 0 4px 0; font-size: 10.5px; }
        .notas { margin-top: 14px; font-size: 9.5px; line-height: 1.6; }
        .notas p { margin: 0 0 6px 0; }
        .nb p { margin: 0 0 3px 0; }
    </style>
</head>
<body>
    <table class="topo no-border">
        <tr>
            <td style="width:75px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                    <img src="<?php echo e(public_path(config('instituto.logotipo'))); ?>" class="logo" alt="Logótipo">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td>
                <p class="inst-nome">Instituto Técnico Profissional da</p>
                <p class="inst-sub">Zambézia - <?php echo e(config('instituto.localidade', 'Mocuba')); ?></p>
            </td>
            <td style="width:260px;" class="inst-dir">
                Rua/Av.: <?php echo e(config('instituto.morada')); ?><br>
                Contacto: <?php echo e(config('instituto.telefone')); ?><br>
                E-mail: <?php echo e(config('instituto.email')); ?><br>
                NUIT: <?php echo e(config('instituto.nuit')); ?>&nbsp;&nbsp;ALVARÁ: <?php echo e(config('instituto.alvara')); ?>

            </td>
        </tr>
    </table>

    <div class="titulo"><?php echo e($titulo); ?></div>

    <table class="mt">
        <tbody>
            <tr>
                <th style="width:22%;"><?php echo e($registroRotulo); ?></th>
                <td style="width:28%;"><?php echo e($registro); ?></td>
                <th style="width:18%;">Emitido em</th>
                <td style="width:32%;"><?php echo e($emitidoEm ?? now()->format('d-m-Y H:i:s')); ?></td>
            </tr>
        </tbody>
    </table>

    <?php echo e($slot); ?>


    <div class="secao" style="margin-top:14px; text-transform:uppercase;"><?php echo e($pagamentoTitulo); ?></div>
    <table>
        <thead>
            <tr>
                <th class="center">Entidade</th>
                <th class="center">Referência</th>
                <th class="center">Montante</th>
                <th class="center">Prazo Pagto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center"><?php echo e($pag['entidade'] ?? ''); ?></td>
                <td class="center"><?php echo e($pag['referencia'] ?? ''); ?></td>
                <td class="center"><strong><?php echo e($pag['montante'] ?? ''); ?></strong></td>
                <td class="center"><?php echo e($pag['prazo'] ?? ''); ?></td>
            </tr>
        </tbody>
    </table>

    <p class="extenso">Extenso, são: <?php echo e($pag['montante_extenso'] ?? ''); ?></p>

    <table>
        <thead>
            <tr>
                <th class="center" style="width:70px;">Ordem</th>
                <th>Referente a:</th>
                <th class="right" style="width:140px;">Montante</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">1</td>
                <td><?php echo e($pag['referente_a'] ?? ''); ?></td>
                <td class="right"><?php echo e($pag['montante'] ?? ''); ?></td>
            </tr>
            <tr>
                <td class="center">2</td>
                <td>Desconto Processado pelo aluno</td>
                <td class="right">0,00</td>
            </tr>
            <tr>
                <td colspan="2" class="right"><strong>Total ...................</strong></td>
                <td class="right"><strong><?php echo e($pag['montante'] ?? ''); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <div class="notas">
        <p><strong>Procedimentos para pagamento</strong></p>
        <p><?php echo e($pag['instrucoes'] ?? ''); ?></p>
        <p>Para confirmação do valor, consulte a lista de pagamentos no itpz.sigi.ac.mz 24h úteis após o pagamento da factura.</p>

        <div class="nb" style="margin-top:8px;">
            <p><strong>NB:</strong></p>
            <p>1) SÓ SERÃO ACEITES PAGAMENTOS FEITOS NO BANCO INDICADO ACIMA E USANDO O PAGAMENTO DE SERVIÇOS!</p>
            <p>2) PAGAMENTOS FEITOS APÓS A DATA LIMITE INDICADA NESTA FACTURA NÃO SERÃO REEMBOLSADOS!</p>
            <p>3) CASO A DATA DA FACTURA TENHA EXPIRADO, SOLICITE NOVA FACTURA E DESCARTE ESTA!</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/components/ficha-pagamento-pdf.blade.php ENDPATH**/ ?>