<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Utilizadores internos']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Utilizadores internos']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Utilizadores internos','subtitulo' => 'Contas de Administração, Direção, Secretaria, Tesouraria e Professores.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Utilizadores internos','subtitulo' => 'Contas de Administração, Direção, Secretaria, Tesouraria e Professores.']); ?>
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
            <form method="GET" action="<?php echo e(route('acessos.utilizadores.index')); ?>" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="<?php echo e($pesquisa); ?>" placeholder="Nome, utilizador ou email">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="perfil">Perfil</label>
                    <select class="form-input" id="perfil" name="perfil">
                        <option value="">Todos</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $perfis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($item['name']); ?>" <?php if($perfil === $item['name']): echo 'selected'; endif; ?>><?php echo e($item['label']); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="<?php echo e(route('acessos.utilizadores.index')); ?>" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: <?php echo e($utilizadores->total()); ?></span>
        <a href="<?php echo e(route('acessos.utilizadores.create')); ?>" class="btn btn-primary">Novo utilizador</a>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Nome</th>
                        <th style="text-align:left; padding:10px 12px;">Utilizador</th>
                        <th style="text-align:left; padding:10px 12px;">Perfil</th>
                        <th style="text-align:left; padding:10px 12px;">Contacto</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $utilizadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $utilizador): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td style="padding:10px 12px;">
                                <div style="font-weight:600;"><?php echo e($utilizador->nome); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($utilizador->deve_alterar_senha): ?>
                                    <div style="color:var(--aviso-t); font-size:12px;">Senha temporária por alterar</div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;"><?php echo e($utilizador->utilizador); ?></td>
                            <td style="padding:10px 12px;"><?php echo e($utilizador->perfilLabel()); ?></td>
                            <td style="padding:10px 12px;">
                                <div><?php echo e($utilizador->telefone ?: '—'); ?></div>
                                <div style="color:var(--texto-suave); font-size:12px;"><?php echo e($utilizador->email ?: 'Sem email'); ?></div>
                            </td>
                            <td style="padding:10px 12px;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($utilizador->activo): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inactivo</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <a href="<?php echo e(route('acessos.utilizadores.edit', $utilizador)); ?>" class="btn btn-secondary btn-sm">Editar</a>

                                    <form method="POST" action="<?php echo e(route('acessos.utilizadores.repor-senha', $utilizador)); ?>" style="margin:0;" onsubmit="return confirm('Repor a senha deste utilizador? Será gerada uma senha temporária.');">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-secondary btn-sm">Repor senha</button>
                                    </form>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $utilizadorActual?->is($utilizador)): ?>
                                        <form method="POST" action="<?php echo e(route('acessos.utilizadores.estado', $utilizador)); ?>" style="margin:0;" onsubmit="return confirm('<?php echo e($utilizador->activo ? 'Desactivar' : 'Activar'); ?> este utilizador?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn <?php echo e($utilizador->activo ? 'btn-danger' : 'btn-success'); ?> btn-sm">
                                                <?php echo e($utilizador->activo ? 'Desactivar' : 'Activar'); ?>

                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge badge-neutral">A sua conta</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Nenhum utilizador interno encontrado.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($utilizadores->hasPages()): ?>
            <div class="card-footer"><?php echo e($utilizadores->links()); ?></div>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/acessos/utilizadores/index.blade.php ENDPATH**/ ?>