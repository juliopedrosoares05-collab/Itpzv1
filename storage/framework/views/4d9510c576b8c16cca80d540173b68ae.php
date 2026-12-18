<?php if (isset($component)) { $__componentOriginal1e6834b7596effc838ab3adb1475b477 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e6834b7596effc838ab3adb1475b477 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.guest','data' => ['title' => 'Confirmação']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.guest'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Confirmação']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div>
        <h2 class="text-xl font-semibold text-texto">Confirmar código</h2>
        <p class="mt-2 text-sm leading-6 text-texto-suave">
            Enviámos um código de confirmação para o seu <?php echo e($canal); ?> registado. Introduza o código para continuar.
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($destino): ?>
                <span class="block mt-1">Destino: <?php echo e($destino); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
            <?php if (isset($component)) { $__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.alerta','data' => ['tipo' => 'sucesso','class' => 'mt-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alerta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tipo' => 'sucesso','class' => 'mt-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(session('status')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17)): ?>
<?php $attributes = $__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17; ?>
<?php unset($__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17)): ?>
<?php $component = $__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17; ?>
<?php unset($__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17); ?>
<?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <?php if (isset($component)) { $__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.alerta','data' => ['tipo' => 'erro','class' => 'mt-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alerta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tipo' => 'erro','class' => 'mt-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($errors->first()); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17)): ?>
<?php $attributes = $__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17; ?>
<?php unset($__attributesOriginalb80a6fff4f7aa7ff6a6582004c943f17); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17)): ?>
<?php $component = $__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17; ?>
<?php unset($__componentOriginalb80a6fff4f7aa7ff6a6582004c943f17); ?>
<?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form method="POST" action="<?php echo e(route('two-factor.store')); ?>" class="mt-6 space-y-4">
            <?php echo csrf_field(); ?>
            <?php if (isset($component)) { $__componentOriginal7a88c58e44c3cda8572ec7bbb6281210 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7a88c58e44c3cda8572ec7bbb6281210 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.campo','data' => ['label' => 'Código de confirmação','for' => 'codigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Código de confirmação','for' => 'codigo']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <input id="codigo" name="codigo" type="text" inputmode="numeric" autocomplete="one-time-code" required autofocus
                    class="itpz-input" placeholder="000000">
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7a88c58e44c3cda8572ec7bbb6281210)): ?>
<?php $attributes = $__attributesOriginal7a88c58e44c3cda8572ec7bbb6281210; ?>
<?php unset($__attributesOriginal7a88c58e44c3cda8572ec7bbb6281210); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7a88c58e44c3cda8572ec7bbb6281210)): ?>
<?php $component = $__componentOriginal7a88c58e44c3cda8572ec7bbb6281210; ?>
<?php unset($__componentOriginal7a88c58e44c3cda8572ec7bbb6281210); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal0f7c739fdbf7d037c09e8a271c0e24be = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0f7c739fdbf7d037c09e8a271c0e24be = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.botao','data' => ['variante' => 'principal','tipo' => 'submit','class' => 'w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.botao'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variante' => 'principal','tipo' => 'submit','class' => 'w-full']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Confirmar <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0f7c739fdbf7d037c09e8a271c0e24be)): ?>
<?php $attributes = $__attributesOriginal0f7c739fdbf7d037c09e8a271c0e24be; ?>
<?php unset($__attributesOriginal0f7c739fdbf7d037c09e8a271c0e24be); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0f7c739fdbf7d037c09e8a271c0e24be)): ?>
<?php $component = $__componentOriginal0f7c739fdbf7d037c09e8a271c0e24be; ?>
<?php unset($__componentOriginal0f7c739fdbf7d037c09e8a271c0e24be); ?>
<?php endif; ?>
        </form>

        <form method="POST" action="<?php echo e(route('two-factor.resend')); ?>" class="mt-4">
            <?php echo csrf_field(); ?>
            <button type="submit" class="text-sm font-medium text-marca-hover hover:underline">Reenviar código</button>
        </form>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-4 border-t border-borda pt-4">
            <?php echo csrf_field(); ?>
            <button type="submit" class="text-sm font-medium text-texto-suave hover:text-texto">Cancelar e voltar</button>
        </form>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1e6834b7596effc838ab3adb1475b477)): ?>
<?php $attributes = $__attributesOriginal1e6834b7596effc838ab3adb1475b477; ?>
<?php unset($__attributesOriginal1e6834b7596effc838ab3adb1475b477); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1e6834b7596effc838ab3adb1475b477)): ?>
<?php $component = $__componentOriginal1e6834b7596effc838ab3adb1475b477; ?>
<?php unset($__componentOriginal1e6834b7596effc838ab3adb1475b477); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/auth/two-factor.blade.php ENDPATH**/ ?>