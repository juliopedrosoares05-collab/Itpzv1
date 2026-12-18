<?php
    $estudante = $cobranca->estudante;
?>

<?php if (isset($component)) { $__componentOriginal1813e1bbba53bb64a28e6a2356b19d9f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1813e1bbba53bb64a28e6a2356b19d9f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ficha-pagamento-pdf','data' => ['titulo' => 'Guia de Pagamento','registroRotulo' => 'Referência nº','registro' => ''.e($cobranca->referencia).'','pagamentoTitulo' => 'Detalhes para pagamento de '.e($pag['referente_a']).'','pag' => $pag]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ficha-pagamento-pdf'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Guia de Pagamento','registro-rotulo' => 'Referência nº','registro' => ''.e($cobranca->referencia).'','pagamento-titulo' => 'Detalhes para pagamento de '.e($pag['referente_a']).'','pag' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pag)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="secao">Dados do Estudante:</div>
    <table>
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
<?php if (isset($__attributesOriginal1813e1bbba53bb64a28e6a2356b19d9f)): ?>
<?php $attributes = $__attributesOriginal1813e1bbba53bb64a28e6a2356b19d9f; ?>
<?php unset($__attributesOriginal1813e1bbba53bb64a28e6a2356b19d9f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1813e1bbba53bb64a28e6a2356b19d9f)): ?>
<?php $component = $__componentOriginal1813e1bbba53bb64a28e6a2356b19d9f; ?>
<?php unset($__componentOriginal1813e1bbba53bb64a28e6a2356b19d9f); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/portal/ficha-pagamento-pdf.blade.php ENDPATH**/ ?>