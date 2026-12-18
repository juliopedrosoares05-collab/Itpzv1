<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'titulo' => '',
    'registroRotulo' => 'Registo nº',
    'registro' => '-',
    'emitidoEm' => null,
    'pagamentoTitulo' => 'Detalhes para pagamento',
    'pag' => [],
    'downloadUrl' => null,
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
    'downloadUrl' => null,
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($titulo); ?> - <?php echo e($registro); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app-tema.css')); ?>">
    <style>
        body { background: var(--superficie); margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; color: var(--texto); font-size: 13px; }
        .ficha { max-width: 800px; margin: 0 auto; padding: 24px; }
        .ficha-acoes { display: flex; gap: 10px; justify-content: flex-end; margin-bottom: 16px; }
        .ficha-btn { min-height: 44px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
        .ficha-btn-print { background: var(--marca); color: var(--marca-texto); border: 1px solid var(--marca); }
        .ficha-btn-back { background: var(--superficie); color: var(--texto); border: 1.5px solid var(--borda); }
        .ficha-doc { border: 1px solid var(--borda); padding: 28px 28px 24px; background: var(--superficie); }
        .ficha-topo { display: flex; justify-content: space-between; gap: 20px; align-items: flex-start; margin-bottom: 10px; }
        .ficha-topo-esq { display: flex; gap: 14px; align-items: flex-start; }
        .ficha-logo { width: 68px; height: 68px; object-fit: contain; flex-shrink: 0; }
        .ficha-inst h1 { margin: 0; font-size: 17px; line-height: 1.25; color: var(--texto); font-weight: 700; }
        .ficha-inst .sub { margin: 2px 0 0; font-size: 17px; line-height: 1.25; color: var(--texto); font-weight: 700; }
        .ficha-inst-dir p { margin: 2px 0 0; font-size: 12px; color: var(--texto); line-height: 1.45; text-align: left; }
        .ficha-inst-dir { min-width: 250px; }
        .ficha-titulo { text-align: center; margin: 18px 0 14px; }
        .ficha-titulo h2 { margin: 0; font-size: 20px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.02em; color: var(--texto); }
        .ficha-meta { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; font-size: 13px; }
        .ficha-secao-titulo { margin: 14px 0 8px; font-size: 13px; font-weight: 700; color: var(--texto); }
        .ficha-dados p { margin: 0 0 4px; font-size: 13px; line-height: 1.55; color: var(--texto); }
        .ficha-dados .lbl { color: var(--texto); }
        .ficha-dados .val { font-weight: 400; }
        .ficha-dados-linha { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 24px; }
        .ficha-dados-linha p { margin: 0 0 4px; }
        .ficha-pagamento-grid { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 13px; table-layout: fixed; }
        .ficha-pagamento-grid th, .ficha-pagamento-grid td { border: 1px solid var(--borda); padding: 10px 10px; text-align: center; vertical-align: middle; }
        .ficha-pagamento-grid th { background: var(--superficie-alt); font-weight: 700; color: var(--texto); }
        .ficha-pagamento-grid td { color: var(--texto); }
        .ficha-extenso { margin: 10px 0 6px; font-size: 13px; }
        .ficha-tabela { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 13px; }
        .ficha-tabela th, .ficha-tabela td { border: 1px solid var(--borda); padding: 8px 10px; text-align: left; }
        .ficha-tabela th { background: var(--superficie-alt); font-weight: 700; color: var(--texto); }
        .ficha-tabela .num { text-align: right; white-space: nowrap; }
        .ficha-tabela .total-label { text-align: right; font-weight: 700; }
        .ficha-notas { margin-top: 16px; font-size: 12px; line-height: 1.7; color: var(--texto); }
        .ficha-notas p { margin: 0 0 8px; }
        .ficha-notas .titulo-nota { font-weight: 700; }
        .ficha-nb { margin-top: 10px; font-size: 12px; line-height: 1.7; }
        .ficha-nb p { margin: 0 0 4px; }
        @media (max-width: 640px) {
            .ficha { padding: 12px; }
            .ficha-doc { padding: 16px; }
            .ficha-topo { flex-direction: column; }
            .ficha-inst-dir { min-width: 0; }
            .ficha-dados-linha { grid-template-columns: 1fr; gap: 0; }
            .ficha-meta { flex-direction: column; }
        }
        @media print {
            .ficha-acoes { display: none !important; }
            .ficha { max-width: none; padding: 0; }
            .ficha-doc { border: none; padding: 0; }
            body { background: var(--superficie); }
        }
    </style>
</head>
<body>
    <div class="ficha">
        <div class="ficha-acoes">
            <button type="button" class="ficha-btn ficha-btn-back" onclick="window.history.back()">Voltar</button>
            <button type="button" class="ficha-btn ficha-btn-back" onclick="window.print()">Imprimir</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($downloadUrl)): ?>
                <a class="ficha-btn ficha-btn-print" href="<?php echo e($downloadUrl); ?>">Descarregar PDF</a>
            <?php else: ?>
                <button type="button" class="ficha-btn ficha-btn-print" onclick="window.print()">Descarregar PDF</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="ficha-doc">
            <div class="ficha-topo">
                <div class="ficha-topo-esq">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                        <img src="<?php echo e(asset(config('instituto.logotipo'))); ?>" alt="Logótipo" class="ficha-logo">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="ficha-inst">
                        <h1>Instituto Técnico Profissional da</h1>
                        <p class="sub">Zambézia - <?php echo e(config('instituto.localidade', 'Mocuba')); ?></p>
                    </div>
                </div>
                <div class="ficha-inst-dir">
                    <p>Rua/Av.: <?php echo e(config('instituto.morada')); ?></p>
                    <p>Contacto: <?php echo e(config('instituto.telefone')); ?></p>
                    <p>E-mail: <?php echo e(config('instituto.email')); ?></p>
                    <p>NUIT: <?php echo e(config('instituto.nuit')); ?>&nbsp;&nbsp;&nbsp;ALVARÁ: <?php echo e(config('instituto.alvara')); ?></p>
                </div>
            </div>

            <div class="ficha-titulo">
                <h2><?php echo e($titulo); ?></h2>
            </div>

            <table class="ficha-tabela" style="margin-bottom: 10px;">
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


            <div class="ficha-secao-titulo" style="margin-top:18px; text-transform:uppercase;"><?php echo e($pagamentoTitulo); ?></div>
            <table class="ficha-pagamento-grid">
                <thead>
                    <tr>
                        <th>Entidade</th>
                        <th>Referência</th>
                        <th>Montante</th>
                        <th>Prazo Pagto</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo e($pag['entidade'] ?? ''); ?></td>
                        <td><?php echo e($pag['referencia'] ?? ''); ?></td>
                        <td><strong><?php echo e($pag['montante'] ?? ''); ?></strong></td>
                        <td><?php echo e($pag['prazo'] ?? ''); ?></td>
                    </tr>
                </tbody>
            </table>

            <p class="ficha-extenso">Extenso, são: <?php echo e($pag['montante_extenso'] ?? ''); ?></p>

            <table class="ficha-tabela">
                <thead>
                    <tr>
                        <th style="width:70px; text-align:center;">Ordem</th>
                        <th>Referente a:</th>
                        <th class="num" style="width:160px;">Montante</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align:center;">1</td>
                        <td><?php echo e($pag['referente_a'] ?? ''); ?></td>
                        <td class="num"><?php echo e($pag['montante'] ?? ''); ?></td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">2</td>
                        <td>Desconto Processado pelo aluno</td>
                        <td class="num">0,00</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="total-label">Total ...................</td>
                        <td class="num"><strong><?php echo e($pag['montante'] ?? ''); ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <div class="ficha-notas">
                <p><span class="titulo-nota">Procedimentos para pagamento</span></p>
                <p><?php echo e($pag['instrucoes'] ?? ''); ?></p>
                <p>Para confirmação do valor, consulte a lista de pagamentos no itpz.sigi.ac.mz 24h úteis após o pagamento da factura.</p>

                <div class="ficha-nb">
                    <p><strong>NB:</strong></p>
                    <p>1) SÓ SERÃO ACEITES PAGAMENTOS FEITOS NO BANCO INDICADO ACIMA E USANDO O PAGAMENTO DE SERVIÇOS!</p>
                    <p>2) PAGAMENTOS FEITOS APÓS A DATA LIMITE INDICADA NESTA FACTURA NÃO SERÃO REEMBOLSADOS!</p>
                    <p>3) CASO A DATA DA FACTURA TENHA EXPIRADO, SOLICITE NOVA FACTURA E DESCARTE ESTA!</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/components/ficha-pagamento.blade.php ENDPATH**/ ?>