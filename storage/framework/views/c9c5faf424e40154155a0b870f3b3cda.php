<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Avaliação - '.e($avaliacao->nome).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Avaliação - '.e($avaliacao->nome).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => ''.e($avaliacao->nome).'','subtitulo' => 'Lançamento de notas (0 a 20).']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => ''.e($avaliacao->nome).'','subtitulo' => 'Lançamento de notas (0 a 20).']); ?>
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
        <a href="<?php echo e(route('avaliacoes.index')); ?>" class="btn btn-secondary">← Voltar</a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria','professor'])): ?>
            <a href="<?php echo e(route('avaliacoes.edit', $avaliacao)); ?>" class="btn btn-secondary">Editar avaliação</a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="card" style="margin-bottom:16px;"><div class="card-body">
        <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Turma</p><p style="margin:4px 0 0; font-weight:600;"><?php echo e($avaliacao->turma?->nome ?? '-'); ?></p><p style="margin:2px 0 0; color:var(--texto-suave); font-size:12px;"><?php echo e($avaliacao->turma?->anoLectivo?->nome); ?> / <?php echo e($avaliacao->turma?->curso?->codigo); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Disciplina</p><p style="margin:4px 0 0;"><?php echo e($avaliacao->disciplina?->nome ?? '-'); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Peso</p><p style="margin:4px 0 0;"><?php echo e(number_format((float)$avaliacao->peso, 2, ',', '.')); ?></p></div>
            <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data</p><p style="margin:4px 0 0;"><?php echo e(optional($avaliacao->data_avaliacao)->format('d/m/Y') ?: '-'); ?></p></div>
        </div>
    </div></div>

    <div class="card"><div class="card-body">
        <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Notas dos estudantes</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matriculas->isEmpty()): ?>
            <p style="margin:0; color:var(--texto-suave);">Não há estudantes matriculados nesta turma.</p>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('avaliacoes.notas.guardar', $avaliacao)); ?>">
                <?php echo csrf_field(); ?>
                <div style="overflow-x:auto;">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th style="text-align:left; padding:10px 12px;">Nº estudante</th>
                                <th style="text-align:left; padding:10px 12px;">Nome</th>
                                <th style="text-align:left; padding:10px 12px;">Nota (0–20)</th>
                                <th style="text-align:left; padding:10px 12px;">Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $matriculas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $mat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php ($nota = $notas->get($mat->id)); ?>
                                <tr>
                                    <td style="padding:10px 12px;"><?php echo e($mat->estudante?->numero_estudante); ?></td>
                                    <td style="padding:10px 12px;"><?php echo e($mat->estudante?->nome_completo); ?></td>
                                    <td style="padding:10px 12px; width:140px;">
                                        <input type="hidden" name="notas[<?php echo e($i); ?>][matricula_id]" value="<?php echo e($mat->id); ?>">
                                        <input class="form-input" name="notas[<?php echo e($i); ?>][valor]" type="number" min="0" max="20" step="0.01" value="<?php echo e(old("notas.$i.valor", $nota?->valor)); ?>" placeholder="0-20">
                                    </td>
                                    <td style="padding:10px 12px;">
                                        <input class="form-input" name="notas[<?php echo e($i); ?>][observacao]" value="<?php echo e(old("notas.$i.observacao", $nota?->observacao)); ?>" placeholder="Opcional">
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['notas.*.valor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p style="margin:10px 0 0; color:var(--erro-t); font-size:13px;"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['administrador','secretaria','professor'])): ?>
                    <div style="margin-top:14px;">
                        <button type="submit" class="btn btn-primary">Guardar notas</button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/avaliacoes/show.blade.php ENDPATH**/ ?>