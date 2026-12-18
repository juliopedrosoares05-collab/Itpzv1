<?php if (isset($component)) { $__componentOriginal1e6834b7596effc838ab3adb1475b477 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e6834b7596effc838ab3adb1475b477 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.guest','data' => ['title' => 'Inscrições encerradas']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.guest'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Inscrições encerradas']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="login-wrap">
        <div class="login-card-outer">
            <div class="login-stack">
                <div class="login-card">
                    <h1 class="login-title">Inscrições encerradas</h1>

                    <div class="login-logo-wrap">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                            <img
                                src="<?php echo e(asset(config('instituto.logotipo'))); ?>"
                                alt="Logótipo do <?php echo e(config('instituto.nome')); ?>"
                                class="login-logo"
                                width="110"
                                height="110"
                            >
                        <?php else: ?>
                            <div class="login-logo-fallback" aria-label="<?php echo e(config('instituto.sigla', 'ITPZ')); ?>">
                                <?php echo e(config('instituto.sigla', 'ITPZ')); ?>

                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="login-alert login-alert-error" role="alert">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <p style="margin:0 0 12px; font-size:14px; color:var(--texto); line-height:1.6; text-align:center;">
                        O período de pré-inscrição não está aberto de momento.
                    </p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($proximaJanela): ?>
                        <div style="margin:0 0 16px; padding:14px; border:1px solid var(--borda); border-radius:8px; background:var(--superficie-alt); text-align:center;">
                            <p style="margin:0 0 4px; font-size:13px; color:var(--texto-suave);">Próxima abertura</p>
                            <p style="margin:0; font-size:14px; font-weight:600; color:var(--texto);"><?php echo e($proximaJanela->nome); ?></p>
                            <p style="margin:6px 0 0; font-size:13px; color:var(--texto-suave);">
                                <?php echo e($proximaJanela->inicio_em?->format('d/m/Y H:i')); ?> — <?php echo e($proximaJanela->fim_em?->format('d/m/Y H:i')); ?>

                            </p>
                        </div>
                    <?php else: ?>
                        <p style="margin:0 0 16px; font-size:13px; color:var(--texto-suave); line-height:1.6; text-align:center;">
                            Aguarde a divulgação das datas pela instituição.
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <p style="margin:0 0 16px; font-size:13px; color:var(--texto-suave); line-height:1.6; text-align:center;">
                        Se já fez a pré-inscrição, pode acompanhar o seu pedido.
                    </p>

                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <a href="<?php echo e(route('pre-registo.consulta')); ?>" class="login-link login-link-primary" style="text-decoration:none;">Acompanhar o meu pedido</a>
                        <a href="<?php echo e(route('login')); ?>" class="login-link login-link-secondary" style="text-decoration:none;">Ir para o login</a>
                    </div>

                    <hr class="login-divider">

                    <div class="login-footer">
                        <p class="login-footer-main"><?php echo e(now()->year); ?> | <?php echo e(config('instituto.sigla', 'ITPZ')); ?></p>
                        <p class="login-footer-sub">&copy; Sistema de Gestão do <?php echo e(config('instituto.sigla', 'ITPZ')); ?></p>
                    </div>
                </div>
            </div>
        </div>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/auth/novo-estudante-fechado.blade.php ENDPATH**/ ?>