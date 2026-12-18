<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Avaliações']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Avaliações']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Avaliações','subtitulo' => 'Tabela consolidada por disciplina: Testes e Trabalhos (0–20).']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Avaliações','subtitulo' => 'Tabela consolidada por disciplina: Testes e Trabalhos (0–20).']); ?>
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
            <form method="GET" action="<?php echo e(route('avaliacoes.index')); ?>" class="filtros" data-filtros-avaliacoes>
                <div class="filtros-campo">
                    <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                    <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id" data-auto-submit>
                        <option value="">Todos os anos</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $anos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ano): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($ano->id); ?>" <?php if($filtros['ano_lectivo_id'] == $ano->id): echo 'selected'; endif; ?>><?php echo e($ano->nome); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="curso_id">Curso</label>
                    <select class="form-input" id="curso_id" name="curso_id" data-auto-submit>
                        <option value="">Todos os cursos</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($curso->id); ?>" <?php if($filtros['curso_id'] == $curso->id): echo 'selected'; endif; ?>>
                                <?php echo e($curso->codigo ? $curso->codigo.' — ' : ''); ?><?php echo e($curso->nome); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="turma_id">Turma</label>
                    <select class="form-input" id="turma_id" name="turma_id" data-auto-submit>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $turmas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($t->id); ?>" <?php if($filtros['turma_id'] == $t->id): echo 'selected'; endif; ?>>
                                <?php echo e($t->nome); ?><?php echo e($t->curso?->codigo ? ' — '.$t->curso->codigo : ''); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <option value="">Sem turmas disponíveis</option>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-campo filtros-campo--largo">
                    <label class="form-label" for="estudante_id">Estudante</label>
                    <select class="form-input" id="estudante_id" name="estudante_id" data-auto-submit <?php if($matriculas->isEmpty()): echo 'disabled'; endif; ?>>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $matriculas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($m->estudante_id); ?>" <?php if($filtros['estudante_id'] == $m->estudante_id): echo 'selected'; endif; ?>>
                                <?php echo e($m->estudante?->numero_estudante); ?> — <?php echo e($m->estudante?->nome_completo); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <option value="">Sem estudantes matriculados</option>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Aplicar filtros</button>
                </div>
            </form>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $turma || ! $matricula): ?>
        <div class="card">
            <div class="card-body" style="text-align:center; color:var(--texto-suave);">
                Seleccione um ano lectivo, curso, turma e estudante para consultar e lançar as notas.
            </div>
        </div>
    <?php else: ?>
        <?php
            $podeEditar = auth()->user()?->hasAnyRole(['administrador', 'secretaria', 'professor']);
        ?>

        <div class="card">
            <form method="POST" action="<?php echo e(route('avaliacoes.matriz.guardar')); ?>" id="form-matriz">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="ano_lectivo_id" value="<?php echo e($turma->ano_lectivo_id); ?>">
                <input type="hidden" name="curso_id" value="<?php echo e($turma->curso_id); ?>">
                <input type="hidden" name="turma_id" value="<?php echo e($turma->id); ?>">
                <input type="hidden" name="estudante_id" value="<?php echo e($matricula->estudante_id); ?>">

                <div class="card-header">
                    <div class="matriz-identificacao" style="margin-bottom:0;">
                        <div>
                            <h2><?php echo e($matricula->estudante?->nome_completo); ?></h2>
                            <p>
                                <?php echo e($matricula->estudante?->numero_estudante); ?>

                                &middot; <?php echo e($turma->nome); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($turma->curso?->nome): ?> &middot; <?php echo e($turma->curso->nome); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                &middot; <?php echo e($turma->anoLectivo?->nome); ?>

                            </p>
                        </div>
                        <div class="matriz-legenda">
                            <span class="matriz-legenda-item"><span class="badge badge-success">Aprovado</span> &ge; 10</span>
                            <span class="matriz-legenda-item"><span class="badge badge-danger">Reprovado</span> &lt; 10</span>
                            <span class="matriz-legenda-item"><span class="badge badge-neutral">Pendente</span> sem notas</span>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($podeEditar): ?>
                        <button type="submit" class="btn btn-primary">Guardar Avaliações</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="card-body card-body--tabela">
                    <table class="tabela tabela-matriz">
                        <thead>
                            <tr class="matriz-grupos">
                                <th class="col-disciplina" rowspan="2">Disciplina</th>
                                <th class="col-grupo col-grupo--testes" colspan="3">Testes</th>
                                <th class="col-grupo col-grupo--trabalhos" colspan="3">Trabalhos</th>
                                <th class="col-media" rowspan="2">Média Testes</th>
                                <th class="col-media" rowspan="2">Média Trabalhos</th>
                                <th class="col-final" rowspan="2">Classificação Final</th>
                                <th class="col-estado" rowspan="2">Estado</th>
                                <th class="col-acoes" rowspan="2">Acções</th>
                            </tr>
                            <tr class="matriz-slots">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chave => $rotulo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <th class="col-nota <?php echo e(str_starts_with($chave, 'teste') ? 'col-nota--teste' : 'col-nota--trabalho'); ?><?php echo e($chave === 'trabalho_1' ? ' col-nota--inicio' : ''); ?>"><?php echo e($rotulo); ?></th>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $matriz; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linha): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $disciplina = $linha['disciplina'];
                                    $estado = $linha['estado'];
                                    $classeEstado = match ($estado) {
                                        'aprovado' => 'badge-success',
                                        'reprovado' => 'badge-danger',
                                        default => 'badge-neutral',
                                    };
                                    $rotuloEstado = match ($estado) {
                                        'aprovado' => 'Aprovado',
                                        'reprovado' => 'Reprovado',
                                        default => 'Pendente',
                                    };
                                    $mediaTestes = $linha['media_testes'] !== null
                                        ? number_format($linha['media_testes'], 1, ',', '.')
                                        : '—';
                                    $mediaTrabalhos = $linha['media_trabalhos'] !== null
                                        ? number_format($linha['media_trabalhos'], 1, ',', '.')
                                        : '—';
                                    $classificacao = $linha['classificacao'] !== null
                                        ? number_format($linha['classificacao'], 1, ',', '.')
                                        : '—';
                                ?>
                                <tr data-disciplina="<?php echo e($disciplina->id); ?>">
                                    <td class="col-disciplina">
                                        <span class="matriz-disciplina"><?php echo e($disciplina->nome); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($disciplina->codigo): ?>
                                            <span class="matriz-disciplina-codigo"><?php echo e($disciplina->codigo); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chave => $rotulo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php $valor = $linha['valores'][$chave]; ?>
                                        <td class="col-nota">
                                            <input
                                                type="number"
                                                min="0"
                                                max="20"
                                                step="0.1"
                                                inputmode="decimal"
                                                autocomplete="off"
                                                class="nota-input"
                                                name="notas[<?php echo e($disciplina->id); ?>][<?php echo e($chave); ?>]"
                                                data-tipo="<?php echo e(str_starts_with($chave, 'teste') ? 'teste' : 'trabalho'); ?>"
                                                value="<?php echo e($valor !== null && $valor !== '' ? number_format((float) $valor, 2, '.', '') : ''); ?>"
                                                placeholder="—"
                                                aria-label="<?php echo e($rotulo); ?> de <?php echo e($disciplina->nome); ?>"
                                                <?php if(! $podeEditar): echo 'readonly'; endif; ?>
                                            >
                                            <span class="nota-erro" data-erro></span>
                                        </td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <td class="col-media">
                                        <span class="media-valor" data-media-testes><?php echo e($mediaTestes); ?></span>
                                    </td>
                                    <td class="col-media">
                                        <span class="media-valor" data-media-trabalhos><?php echo e($mediaTrabalhos); ?></span>
                                    </td>
                                    <td class="col-final">
                                        <span class="final-valor" data-classificacao><?php echo e($classificacao); ?></span>
                                    </td>
                                    <td class="col-estado">
                                        <span class="badge <?php echo e($classeEstado); ?>" data-estado><?php echo e($rotuloEstado); ?></span>
                                    </td>
                                    <td class="col-acoes">
                                        <a href="<?php echo e(route('avaliacoes.registos', ['turma_id' => $turma->id, 'disciplina_id' => $disciplina->id])); ?>"
                                           class="btn btn-sm btn-secondary" title="Histórico e observações da disciplina">
                                            Histórico
                                        </a>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr>
                                    <td colspan="<?php echo e(count($slots) + 6); ?>" style="padding:18px 14px; color:var(--texto-suave); text-align:center;">
                                        Nenhuma disciplina associada a esta turma.
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <p class="matriz-resumo">Deixe a célula em branco para remover a nota. Valores permitidos: 0 a 20.</p>
                    <div class="matriz-acoes-botoes">
                        <a href="<?php echo e(route('avaliacoes.registos')); ?>" class="btn btn-secondary">Avaliações registadas</a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($podeEditar): ?>
                            <button type="submit" class="btn btn-primary">Guardar Avaliações</button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php $__env->startPush('scripts'); ?>
        <script src="<?php echo e(asset('assets/js/avaliacoes.js')); ?>" defer></script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/avaliacoes/index.blade.php ENDPATH**/ ?>