<?php
    $estudante = $cobranca->estudante;
?>

<?php if (isset($component)) { $__componentOriginal1aebadfd6dfc311fa4c50b728c8de95f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1aebadfd6dfc311fa4c50b728c8de95f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ficha-pagamento','data' => ['titulo' => 'Guia de Pagamento','registroRotulo' => 'Referência nº','registro' => ''.e($cobranca->referencia).'','pagamentoTitulo' => 'Detalhes para pagamento de '.e($pag['referente_a']).'','pag' => $pag,'downloadUrl' => route('portal.cobrancas.ficha.pdf', $cobranca)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ficha-pagamento'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Guia de Pagamento','registro-rotulo' => 'Referência nº','registro' => ''.e($cobranca->referencia).'','pagamento-titulo' => 'Detalhes para pagamento de '.e($pag['referente_a']).'','pag' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pag),'download-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('portal.cobrancas.ficha.pdf', $cobranca))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="ficha-secao-titulo">Dados do Estudante:</div>
    <table class="ficha-tabela ficha-tabela-dados">
        <tbody>
            <tr>
                <th style="width:22%;">Estudante</th>
                <td colspan="3"><?php echo e($estudante?->nome_completo ?: '-'); ?></td>
            </tr>
            <tr>
                <th>Número</th>
                <td colspan="3"><?php echo e($estudante?->numero_estudante ?: '-'); ?></td>
            </tr>
            <tr>
                <th>Curso</th>
                <td colspan="3"><?php echo e($estudante?->curso?->nome ?: '-'); ?></td>
            </tr>
            <tr>
                <th style="width:22%;">Emolumento</th>
                <td style="width:28%;"><?php echo e($cobranca->tipoEmolumento?->nome ?: ($cobranca->descricao ?: '-')); ?></td>
                <th style="width:18%;">Período</th>
                <td style="width:32%;"><?php echo e($cobranca->periodo_referencia ?: '-'); ?></td>
            </tr>
        </tbody>
    </table>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1aebadfd6dfc311fa4c50b728c8de95f)): ?>
<?php $attributes = $__attributesOriginal1aebadfd6dfc311fa4c50b728c8de95f; ?>
<?php unset($__attributesOriginal1aebadfd6dfc311fa4c50b728c8de95f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1aebadfd6dfc311fa4c50b728c8de95f)): ?>
<?php $component = $__componentOriginal1aebadfd6dfc311fa4c50b728c8de95f; ?>
<?php unset($__componentOriginal1aebadfd6dfc311fa4c50b728c8de95f); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/portal/ficha-pagamento.blade.php ENDPATH**/ ?>