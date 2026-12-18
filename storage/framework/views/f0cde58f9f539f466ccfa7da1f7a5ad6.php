<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Recibo '.e($recibo->numero_recibo).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Recibo '.e($recibo->numero_recibo).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:16px;">
        <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Recibo '.e($recibo->numero_recibo).'','subtitulo' => 'Comprovativo de pagamento.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Recibo '.e($recibo->numero_recibo).'','subtitulo' => 'Comprovativo de pagamento.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7503744f92753bd0c824e0520708ed3f)): ?>
<?php $attributes = $__attributesOriginal7503744f92753bd0c824e0520708ed3f; ?>
<?php unset($__attributesOriginal7503744f92753bd0c824e0520708ed3f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7503744f92753bd0c824e0520708ed3f)): ?>
<?php $component = $__componentOriginal7503744f92753bd0c824e0520708ed3f; ?>
<?php unset($__componentOriginal7503744f92753bd0c824e0520708ed3f); ?>
<?php endif; ?>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="<?php echo e(route('financeiro.recibos.download', $recibo)); ?>" class="btn btn-primary">Descarregar PDF</a>
            <a href="<?php echo e(route('financeiro.recibos.index')); ?>" class="btn btn-secondary">Voltar</a>
        </div>
    </div>

    <div class="card"><div class="card-body">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px;">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nº do recibo</p><p style="margin:4px 0 0; font-weight:700;"><?php echo e($recibo->numero_recibo); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emitido em</p><p style="margin:4px 0 0;"><?php echo e($recibo->emitido_em?->format('d/m/Y H:i')); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emitido por</p><p style="margin:4px 0 0;"><?php echo e($recibo->emitidoPor?->name ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Valor pago</p><p style="margin:4px 0 0; font-weight:700; font-size:18px;"><?php echo e($recibo->valorFormatado()); ?></p></div>

            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estudante</p><p style="margin:4px 0 0;"><?php echo e($recibo->cobranca?->estudante?->nome_completo ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nº estudante</p><p style="margin:4px 0 0;"><?php echo e($recibo->cobranca?->estudante?->numero_estudante ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emolumento</p><p style="margin:4px 0 0;"><?php echo e($recibo->cobranca?->tipoEmolumento?->nome ?? $recibo->cobranca?->descricao ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Referência da cobrança</p><p style="margin:4px 0 0; font-weight:600;"><?php echo e($recibo->cobranca?->referencia ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Período de referência</p><p style="margin:4px 0 0;"><?php echo e($recibo->cobranca?->periodo_referencia ?: '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0;"><?php echo e($recibo->cobranca?->anoLectivo?->nome ?? '-'); ?></p></div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recibo->observacao): ?>
            <p style="margin:16px 0 0; color:var(--texto-suave); font-size:13px;"><strong style="color:var(--texto);">Observação:</strong> <?php echo e($recibo->observacao); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recibo->cobranca): ?>
            <div style="margin-top:16px;">
                <a href="<?php echo e(route('financeiro.cobrancas.show', $recibo->cobranca)); ?>" class="btn btn-secondary btn-sm">Ver cobrança</a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div></div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/financeiro/recibos/show.blade.php ENDPATH**/ ?>