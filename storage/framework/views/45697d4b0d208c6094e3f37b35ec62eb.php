<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Ano lectivo '.e($anoLectivo->nome).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ano lectivo '.e($anoLectivo->nome).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Ano lectivo '.e($anoLectivo->nome).'','subtitulo' => 'Detalhes e períodos académicos.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Ano lectivo '.e($anoLectivo->nome).'','subtitulo' => 'Detalhes e períodos académicos.']); ?>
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

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="<?php echo e(route('anos-lectivos.index')); ?>" class="btn btn-secondary">← Voltar</a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria'])): ?>
            <a href="<?php echo e(route('anos-lectivos.edit', $anoLectivo)); ?>" class="btn btn-secondary">Editar</a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0; font-weight:700;"><?php echo e($anoLectivo->nome); ?></p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data de início</p><p style="margin:4px 0 0;"><?php echo e(optional($anoLectivo->data_inicio)->format('d/m/Y') ?: '-'); ?></p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data de fim</p><p style="margin:4px 0 0;"><?php echo e(optional($anoLectivo->data_fim)->format('d/m/Y') ?: '-'); ?></p></div>
                <div>
                    <p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                    <p style="margin:4px 0 0;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anoLectivo->activo): ?><span class="badge badge-success">Activo</span><?php else: ?><span class="badge badge-danger">Inactivo</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anoLectivo->actual): ?><span class="badge badge-info" style="margin-left:6px;">Actual</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria'])): ?>
                <div style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($anoLectivo->actual)): ?>
                        <form method="POST" action="<?php echo e(route('anos-lectivos.actual', $anoLectivo)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button type="submit" class="btn btn-secondary">Definir como actual</button>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <form method="POST" action="<?php echo e(route('anos-lectivos.estado', $anoLectivo)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn btn-secondary"><?php echo e($anoLectivo->activo ? 'Desactivar' : 'Activar'); ?></button>
                    </form>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Períodos académicos</h3>

            <div style="overflow-x:auto;">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:10px 12px;">Ordem</th>
                            <th style="text-align:left; padding:10px 12px;">Nome</th>
                            <th style="text-align:left; padding:10px 12px;">Início</th>
                            <th style="text-align:left; padding:10px 12px;">Fim</th>
                            <th style="text-align:left; padding:10px 12px;">Estado</th>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria'])): ?>
                                <th style="text-align:left; padding:10px 12px;">Acções</th>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $anoLectivo->periodos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $periodo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr>
                                <td style="padding:10px 12px;"><?php echo e($periodo->ordem); ?></td>
                                <td style="padding:10px 12px;"><?php echo e($periodo->nome); ?></td>
                                <td style="padding:10px 12px;"><?php echo e(optional($periodo->data_inicio)->format('d/m/Y') ?: '-'); ?></td>
                                <td style="padding:10px 12px;"><?php echo e(optional($periodo->data_fim)->format('d/m/Y') ?: '-'); ?></td>
                                <td style="padding:10px 12px;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($periodo->activo): ?><span class="badge badge-success">Activo</span><?php else: ?><span class="badge badge-danger">Inactivo</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria'])): ?>
                                    <td style="padding:10px 12px;">
                                        <details>
                                            <summary class="btn btn-secondary btn-sm" style="cursor:pointer; display:inline-flex;">Editar</summary>
                                            <form method="POST" action="<?php echo e(route('anos-lectivos.periodos.update', [$anoLectivo, $periodo])); ?>" style="margin-top:10px; display:grid; gap:8px; min-width:260px;">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                <input class="form-input" name="nome" value="<?php echo e($periodo->nome); ?>" required placeholder="Nome">
                                                <input class="form-input" name="ordem" type="number" min="1" max="20" value="<?php echo e($periodo->ordem); ?>" placeholder="Ordem">
                                                <input class="form-input" name="data_inicio" type="date" value="<?php echo e(optional($periodo->data_inicio)->format('Y-m-d')); ?>">
                                                <input class="form-input" name="data_fim" type="date" value="<?php echo e(optional($periodo->data_fim)->format('Y-m-d')); ?>">
                                                <label style="display:flex; gap:8px; align-items:center; font-size:13px;"><input type="checkbox" name="activo" value="1" <?php if($periodo->activo): echo 'checked'; endif; ?>> Activo</label>
                                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                                    <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                                </div>
                                            </form>
                                            <form method="POST" action="<?php echo e(route('anos-lectivos.periodos.destroy', [$anoLectivo, $periodo])); ?>" style="margin-top:8px;" onsubmit="return confirm('Remover este período?');">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-secondary btn-sm">Remover</button>
                                            </form>
                                        </details>
                                    </td>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr><td colspan="<?php echo e(auth()->user()?->hasAnyRole(['administrador','secretaria']) ? 6 : 5); ?>" style="padding:16px 12px; color:var(--texto-suave);">Nenhum período registado.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria'])): ?>
        <div class="card">
            <div class="card-body">
                <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Adicionar período</h3>
                <form method="POST" action="<?php echo e(route('anos-lectivos.periodos.store', $anoLectivo)); ?>" style="display:grid; gap:14px; max-width:720px;">
                    <?php echo csrf_field(); ?>
                    <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                        <div>
                            <label class="form-label" for="periodo_nome">Nome *</label>
                            <input class="form-input" id="periodo_nome" name="nome" value="<?php echo e(old('nome')); ?>" placeholder="Ex.: 1º Semestre" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nome'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label" for="periodo_ordem">Ordem</label>
                            <input class="form-input" id="periodo_ordem" name="ordem" type="number" min="1" max="20" value="<?php echo e(old('ordem', 1)); ?>">
                        </div>
                        <div>
                            <label class="form-label" for="periodo_inicio">Data de início</label>
                            <input class="form-input" id="periodo_inicio" name="data_inicio" type="date" value="<?php echo e(old('data_inicio')); ?>">
                        </div>
                        <div>
                            <label class="form-label" for="periodo_fim">Data de fim</label>
                            <input class="form-input" id="periodo_fim" name="data_fim" type="date" value="<?php echo e(old('data_fim')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['data_fim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Adicionar período</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/academico/anos-lectivos/show.blade.php ENDPATH**/ ?>