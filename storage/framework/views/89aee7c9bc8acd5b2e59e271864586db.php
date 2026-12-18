<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Matrículas']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Matrículas']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Matrículas','subtitulo' => 'Gestão de matrículas dos estudantes por ano lectivo.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Matrículas','subtitulo' => 'Gestão de matrículas dos estudantes por ano lectivo.']); ?>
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

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('matriculas.index')); ?>" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Estudante</label>
                    <input class="form-input" id="q" name="q" value="<?php echo e(request('q')); ?>" placeholder="Nome ou nº">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                    <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id">
                        <option value="">Todos</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $anos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ano): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($ano->id); ?>" <?php if(request('ano_lectivo_id') == $ano->id): echo 'selected'; endif; ?>><?php echo e($ano->nome); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="curso_id">Curso</label>
                    <select class="form-input" id="curso_id" name="curso_id">
                        <option value="">Todos</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($curso->id); ?>" <?php if(request('curso_id') == $curso->id): echo 'selected'; endif; ?>><?php echo e($curso->codigo); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="estado">Estado</label>
                    <select class="form-input" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="matriculado" <?php if(request('estado')==='matriculado'): echo 'selected'; endif; ?>>Matriculado</option>
                        <option value="anulada" <?php if(request('estado')==='anulada'): echo 'selected'; endif; ?>>Anulada</option>
                        <option value="concluida" <?php if(request('estado')==='concluida'): echo 'selected'; endif; ?>>Concluída</option>
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="<?php echo e(route('matriculas.index')); ?>" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria'])): ?>
        <div class="pagina-acoes" style="justify-content:flex-end;">
            <a href="<?php echo e(route('matriculas.create')); ?>" class="btn btn-primary">Nova matrícula</a>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Nº matrícula</th>
                        <th style="text-align:left; padding:10px 12px;">Estudante</th>
                        <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                        <th style="text-align:left; padding:10px 12px;">Curso/Nível</th>
                        <th style="text-align:left; padding:10px 12px;">Turma</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $matriculas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $matricula): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td style="padding:10px 12px; font-weight:600;"><?php echo e($matricula->numero_matricula); ?></td>
                            <td style="padding:10px 12px;"><?php echo e($matricula->estudante?->nome_completo ?? '-'); ?><div style="color:var(--texto-suave); font-size:12px;"><?php echo e($matricula->estudante?->numero_estudante); ?></div></td>
                            <td style="padding:10px 12px;"><?php echo e($matricula->anoLectivo?->nome ?? '-'); ?></td>
                            <td style="padding:10px 12px;"><?php echo e($matricula->curso?->codigo ?? '-'); ?> / <?php echo e($matricula->nivel?->nome ?? '-'); ?></td>
                            <td style="padding:10px 12px;"><?php echo e($matricula->turma?->codigo ?? '-'); ?></td>
                            <td style="padding:10px 12px;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matricula->estado === 'matriculado'): ?>
                                    <span class="badge badge-success">Matriculado</span>
                                <?php elseif($matricula->estado === 'concluida'): ?>
                                    <span class="badge badge-info">Concluída</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Anulada</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="<?php echo e(route('matriculas.show', $matricula)); ?>" class="btn btn-secondary btn-sm">Ver</a>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr><td colspan="7" style="padding:16px 12px; color:var(--texto-suave);">Nenhuma matrícula registada.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matriculas->hasPages()): ?>
            <div class="card-footer"><?php echo e($matriculas->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/inscricoes/matriculas/index.blade.php ENDPATH**/ ?>