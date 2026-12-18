<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Relatórios financeiros']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Relatórios financeiros']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Relatórios financeiros','subtitulo' => 'Resumo de cobranças por estado, tipo de emolumento e período.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Relatórios financeiros','subtitulo' => 'Resumo de cobranças por estado, tipo de emolumento e período.']); ?>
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

    <div class="card" style="margin-bottom:16px;"><div class="card-body">
        <form method="GET" action="<?php echo e(route('financeiro.relatorios.index')); ?>" class="filtros">
            <div class="filtros-campo">
                <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id">
                    <option value="">Todos</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $anos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ano): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($ano->id); ?>" <?php if((string) $filtros['ano_lectivo_id'] === (string) $ano->id): echo 'selected'; endif; ?>><?php echo e($ano->nome); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="tipo_emolumento_id">Tipo de emolumento</label>
                <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id">
                    <option value="">Todos</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($tipo->id); ?>" <?php if((string) $filtros['tipo_emolumento_id'] === (string) $tipo->id): echo 'selected'; endif; ?>><?php echo e($tipo->nome); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="periodo_referencia">Período (AAAA-MM)</label>
                <input class="form-input" id="periodo_referencia" name="periodo_referencia" value="<?php echo e($filtros['periodo_referencia']); ?>" placeholder="2026-03" maxlength="7">
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="estado">Estado</label>
                <select class="form-input" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="pendente" <?php if($filtros['estado'] === 'pendente'): echo 'selected'; endif; ?>>Pendente</option>
                    <option value="paga" <?php if($filtros['estado'] === 'paga'): echo 'selected'; endif; ?>>Paga</option>
                    <option value="cancelada" <?php if($filtros['estado'] === 'cancelada'): echo 'selected'; endif; ?>>Cancelada</option>
                </select>
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="data_inicio">Registado de</label>
                <input class="form-input" id="data_inicio" name="data_inicio" type="date" value="<?php echo e($filtros['data_inicio']); ?>">
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="data_fim">Registado até</label>
                <input class="form-input" id="data_fim" name="data_fim" type="date" value="<?php echo e($filtros['data_fim']); ?>">
            </div>
            <div class="filtros-campo">
                <label class="form-label" for="agrupar">Agrupar por</label>
                <select class="form-input" id="agrupar" name="agrupar">
                    <option value="tipo" <?php if($filtros['agrupar'] === 'tipo'): echo 'selected'; endif; ?>>Tipo de emolumento</option>
                    <option value="periodo" <?php if($filtros['agrupar'] === 'periodo'): echo 'selected'; endif; ?>>Período de referência</option>
                </select>
            </div>
            <div class="filtros-acoes">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="<?php echo e(route('financeiro.relatorios.index')); ?>" class="btn btn-secondary">Limpar</a>
            </div>
        </form>
        <div style="margin-top:12px;">
            <a href="<?php echo e(route('financeiro.relatorios.exportar', array_filter($filtros, fn ($v) => $v !== null && $v !== ''))); ?>" class="btn btn-secondary">Exportar CSV</a>
        </div>
    </div></div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; margin-bottom:16px;">
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Cobranças</p>
            <p style="margin:6px 0 0; font-size:22px; font-weight:700;"><?php echo e($totais['quantidade']); ?></p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Pendente</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700; color:var(--aviso-t);"><?php echo e($totais['pendente']); ?></p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Pago</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700; color:var(--verde-600);"><?php echo e($totais['paga']); ?></p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Cancelado</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700; color:var(--erro-t);"><?php echo e($totais['cancelada']); ?></p>
        </div></div>
        <div class="card"><div class="card-body">
            <p style="margin:0; color:var(--texto-suave); font-size:13px;">Total emitido</p>
            <p style="margin:6px 0 0; font-size:18px; font-weight:700;"><?php echo e($totais['total']); ?></p>
        </div></div>
    </div>

    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;"><?php echo e($filtros['agrupar'] === 'periodo' ? 'Período' : 'Tipo de emolumento'); ?></th>
                <th style="text-align:left; padding:10px 12px;">Quantidade</th>
                <th style="text-align:left; padding:10px 12px;">Pendente</th>
                <th style="text-align:left; padding:10px 12px;">Pago</th>
                <th style="text-align:left; padding:10px 12px;">Cancelado</th>
                <th style="text-align:left; padding:10px 12px;">Total</th>
            </tr></thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $grupos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grupo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="padding:10px 12px; font-weight:600;"><?php echo e($grupo['rotulo']); ?></td>
                        <td style="padding:10px 12px;"><?php echo e($grupo['quantidade']); ?></td>
                        <td style="padding:10px 12px;"><?php echo e($grupo['pendente']); ?></td>
                        <td style="padding:10px 12px;"><?php echo e($grupo['paga']); ?></td>
                        <td style="padding:10px 12px;"><?php echo e($grupo['cancelada']); ?></td>
                        <td style="padding:10px 12px; font-weight:700;"><?php echo e($grupo['total']); ?></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr><td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Sem cobranças para os filtros seleccionados.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/financeiro/relatorios/index.blade.php ENDPATH**/ ?>