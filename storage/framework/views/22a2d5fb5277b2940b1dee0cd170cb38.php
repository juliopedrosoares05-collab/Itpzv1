<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Cobrança '.e($cobranca->referencia).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Cobrança '.e($cobranca->referencia).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Cobrança','subtitulo' => 'Detalhes da cobrança/referência.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Cobrança','subtitulo' => 'Detalhes da cobrança/referência.']); ?>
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
    <div style="margin-bottom:12px;"><a href="<?php echo e(route('financeiro.cobrancas.index')); ?>" class="btn btn-secondary">← Voltar</a></div>
    <div class="card" style="margin-bottom:16px;"><div class="card-body">
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Referência</p><p style="margin:4px 0 0; font-weight:700;"><?php echo e($cobranca->referencia); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                <p style="margin:4px 0 0;"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cobranca->estado==='paga'): ?><span class="badge badge-success">Paga</span><?php elseif($cobranca->estado==='cancelada'): ?><span class="badge badge-danger">Cancelada</span><?php else: ?><span class="badge badge-warning">Pendente</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
            </div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Valor</p><p style="margin:4px 0 0; font-weight:700;"><?php echo e($cobranca->valorFormatado()); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Vencimento</p><p style="margin:4px 0 0;"><?php echo e(optional($cobranca->data_vencimento)->format('d/m/Y') ?: '-'); ?></p></div>
        </div>
        <hr style="margin:16px 0; border:none; border-top:1px solid var(--borda);">
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estudante</p><p style="margin:4px 0 0; font-weight:600;"><?php echo e($cobranca->estudante?->nome_completo ?? '-'); ?></p><p style="margin:2px 0 0; color:var(--texto-suave); font-size:13px;"><?php echo e($cobranca->estudante?->numero_estudante); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Emolumento</p><p style="margin:4px 0 0;"><?php echo e($cobranca->tipoEmolumento?->nome ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Descrição</p><p style="margin:4px 0 0;"><?php echo e($cobranca->descricao); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Matrícula</p><p style="margin:4px 0 0;"><?php echo e($cobranca->matricula?->numero_matricula ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Período de referência</p><p style="margin:4px 0 0;"><?php echo e($cobranca->periodo_referencia ?: '-'); ?></p></div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cobranca->pago_em): ?>
            <p style="margin:16px 0 0; color:var(--texto-suave); font-size:13px;">Pago em: <?php echo e($cobranca->pago_em->format('d/m/Y H:i')); ?> | Método: <?php echo e($cobranca->metodo_pagamento ?: '-'); ?> | Confirmado por: <?php echo e($cobranca->confirmadoPor?->nome ?? '-'); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cobranca->observacao): ?>
            <p style="margin:8px 0 0; color:var(--texto-suave); font-size:13px;">Observação: <?php echo e($cobranca->observacao); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cobranca->recibo): ?>
            <div class="alert alert-success" style="margin-top:16px;">
                <div>
                    <strong>Recibo emitido:</strong> <?php echo e($cobranca->recibo->numero_recibo); ?> (<?php echo e($cobranca->recibo->emitido_em?->format('d/m/Y H:i')); ?>)
                    <div style="margin-top:8px; display:flex; gap:8px; flex-wrap:wrap;">
                        <a href="<?php echo e(route('financeiro.recibos.show', $cobranca->recibo)); ?>" class="btn btn-secondary btn-sm">Ver recibo</a>
                        <a href="<?php echo e(route('financeiro.recibos.download', $cobranca->recibo)); ?>" class="btn btn-primary btn-sm">Descarregar recibo (PDF)</a>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cobranca->estado === 'pendente' && auth()->user()?->hasAnyRole(['administrador','tesouraria'])): ?>
            <hr style="margin:16px 0; border:none; border-top:1px solid var(--borda);">
            <h3 style="margin:0 0 10px; font-size:15px; color:var(--texto);">Confirmar pagamento</h3>
            <form method="POST" action="<?php echo e(route('financeiro.cobrancas.confirmar', $cobranca)); ?>" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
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
            <form method="POST" action="<?php echo e(route('financeiro.cobrancas.cancelar', $cobranca)); ?>" style="margin-top:10px;" onsubmit="return confirm('Cancelar esta cobrança?');">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" class="btn btn-secondary">Cancelar cobrança</button>
            </form>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/financeiro/cobrancas/show.blade.php ENDPATH**/ ?>