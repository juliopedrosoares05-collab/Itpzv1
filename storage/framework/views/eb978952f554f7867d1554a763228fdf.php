<?php if (isset($component)) { $__componentOriginal1e6834b7596effc838ab3adb1475b477 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e6834b7596effc838ab3adb1475b477 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.guest','data' => ['title' => 'Consultar pré-registo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.guest'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Consultar pré-registo']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="reg-page">
        <div class="reg-page-watermark" aria-hidden="true">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                <img src="<?php echo e(asset(config('instituto.logotipo'))); ?>" alt="">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <header class="reg-header">
            <div class="reg-header-inner">
                <div class="reg-header-brand">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                        <img src="<?php echo e(asset(config('instituto.logotipo'))); ?>" alt="Logótipo <?php echo e(config('instituto.sigla')); ?>" class="reg-header-logo">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div style="min-width:0;">
                        <p class="reg-header-name">Instituto Técnico Profissional da Zambézia</p>
                        <p class="reg-header-place">Mocuba, Zambézia</p>
                    </div>
                </div>
                <a href="<?php echo e(route('login')); ?>" class="reg-header-link">Voltar ao login</a>
            </div>
        </header>

        <main class="reg-main">
            <div class="reg-container">
                <div class="reg-intro">
                    <h1 class="reg-title">Acesso do candidato</h1>
                    <p class="reg-subtitle">Entre com o seu utilizador e palavra-passe para ver ou actualizar os dados do seu pedido.</p>
                </div>

                <div class="reg-card">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                        <div class="reg-card-watermark" aria-hidden="true">
                            <img src="<?php echo e(asset(config('instituto.logotipo'))); ?>" alt="">
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="reg-card-body">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($erroConsulta)): ?>
                            <div class="alert alert-danger" role="alert" style="margin-bottom:18px;">
                                <div><strong>Erro:</strong> <?php echo e($erroConsulta); ?></div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(empty($preRegisto)): ?>
                            <form method="POST" action="<?php echo e(route('pre-registo.consultar')); ?>" novalidate>
                                <?php echo csrf_field(); ?>
                                <div class="reg-grid">
                                    <div class="reg-col-full">
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Utilizador','for' => 'utilizador_consulta','obrigatorio' => true,'erro' => $errors->first('utilizador_consulta'),'ajuda' => 'Utilizador que definiu no registo.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Utilizador','for' => 'utilizador_consulta','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('utilizador_consulta')),'ajuda' => 'Utilizador que definiu no registo.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('utilizador_consulta') ? 'is-invalid' : ''); ?>" id="utilizador_consulta" name="utilizador_consulta" type="text" value="<?php echo e(old('utilizador_consulta', $utilizador_consulta ?? '')); ?>" required autocomplete="username" placeholder="Ex.: julio" aria-describedby="utilizador_consulta-ajuda<?php echo e($errors->has('utilizador_consulta') ? ' utilizador_consulta-erro' : ''); ?>">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div class="reg-col-full">
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Palavra-passe','for' => 'senha','obrigatorio' => true,'erro' => $errors->first('senha')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Palavra-passe','for' => 'senha','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('senha'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('senha') ? 'is-invalid' : ''); ?>" id="senha" name="senha" type="password" required autocomplete="current-password" aria-describedby="<?php echo e($errors->has('senha') ? 'senha-erro' : ''); ?>">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                </div>
                                <div class="reg-acoes">
                                    <div>
                                        <a class="btn-secondary" href="<?php echo e(route('login')); ?>" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; color:var(--texto); font-weight:600; text-decoration:none;">Voltar ao login</a>
                                    </div>
                                    <div class="reg-acoes-direita">
                                        <?php if (isset($component)) { $__componentOriginal064d46e3c10a910bd837a8698fda0d60 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal064d46e3c10a910bd837a8698fda0d60 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.botao','data' => ['variante' => 'principal','tipo' => 'submit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('botao'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variante' => 'principal','tipo' => 'submit']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Consultar <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal064d46e3c10a910bd837a8698fda0d60)): ?>
<?php $attributes = $__attributesOriginal064d46e3c10a910bd837a8698fda0d60; ?>
<?php unset($__attributesOriginal064d46e3c10a910bd837a8698fda0d60); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal064d46e3c10a910bd837a8698fda0d60)): ?>
<?php $component = $__componentOriginal064d46e3c10a910bd837a8698fda0d60; ?>
<?php unset($__componentOriginal064d46e3c10a910bd837a8698fda0d60); ?>
<?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        <?php else: ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($status)): ?>
                                <div class="alert alert-success" role="status" style="margin-bottom:18px;">
                                    <div><?php echo e($status); ?></div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="alert alert-info" role="status" style="margin-bottom:18px;">
                                <div><strong>Estado:</strong> Inscrito por cadastrar</div>
                                <div style="margin-top:4px; font-size:13px;">Pode actualizar os seus dados enquanto o pedido aguarda confirmação da Secretaria.</div>
                            </div>
                                                        <div style="margin-bottom:20px; padding:16px; border:1px solid var(--borda); border-radius:10px; background:var(--superficie);">
                                <h2 style="margin:0 0 6px; font-size:16px; color:var(--texto);">Documentos de inscri??o</h2>
                                <p style="margin:0 0 14px; font-size:13px; color:var(--texto-suave); line-height:1.5;">Envie os documentos obrigat?rios (PDF, JPG ou PNG, m?x. 5 MB). A Secretaria ir? validar cada documento.</p>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('tipo') || $errors->has('documento')): ?>
                                    <div class="alert alert-danger" role="alert" style="margin-bottom:12px;">
                                        <?php echo e($errors->first('tipo') ?: $errors->first('documento')); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div style="display:grid; gap:10px;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($checklistDocumentos ?? $preRegisto->checklistDocumentos()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php $doc = $item['documento']; ?>
                                        <div style="padding:12px; border:1px solid var(--borda); border-radius:8px; background:var(--superficie-alt);">
                                            <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start; flex-wrap:wrap;">
                                                <div style="min-width:220px;">
                                                    <div style="font-size:14px; font-weight:600; color:var(--texto);"><?php echo e($item['label']); ?></div>
                                                    <div style="margin-top:4px; font-size:12px; color:var(--texto-suave);">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $doc): ?>
                                                            <span>N?o enviado</span>
                                                        <?php else: ?>
                                                            <a href="<?php echo e(route('pre-registo.documentos.download', $doc)); ?>" style="color:var(--marca);"><?php echo e($doc->nome_original); ?></a>
                                                            <span> ? <?php echo e($doc->created_at?->format('d/m/Y H:i')); ?></span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doc?->observacao): ?>
                                                        <div style="margin-top:4px; font-size:12px; color:var(--texto-suave);">Observa??o: <?php echo e($doc->observacao); ?></div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                                <div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $doc): ?>
                                                        <span class="badge" style="background:var(--superficie); color:var(--texto-suave); border:1px solid var(--borda);">Em falta</span>
                                                    <?php elseif($doc->estado === 'aprovado'): ?>
                                                        <span class="badge badge-success">Aprovado</span>
                                                    <?php elseif($doc->estado === 'rejeitado'): ?>
                                                        <span class="badge badge-danger">Rejeitado</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">Pendente</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                            <form method="POST" action="<?php echo e(route('pre-registo.documentos.upload')); ?>" enctype="multipart/form-data" style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap; align-items:flex-end;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="tipo" value="<?php echo e($item['tipo']); ?>">
                                                <div style="flex:1; min-width:220px;">
                                                    <label class="form-label" for="doc_<?php echo e($item['tipo']); ?>" style="font-size:12px;"><?php echo e($doc ? 'Substituir ficheiro' : 'Carregar ficheiro'); ?></label>
                                                    <input class="form-input" id="doc_<?php echo e($item['tipo']); ?>" name="documento" type="file" accept=".pdf,.jpg,.jpeg,.png">
                                                </div>
                                                <button type="submit" class="btn btn-secondary"><?php echo e($doc ? 'Substituir' : 'Enviar'); ?></button>
                                            </form>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
<div style="margin-bottom:16px; padding:12px 14px; border:1px solid var(--borda); border-radius:10px; background:var(--superficie-alt); font-size:14px; color:var(--texto-suave);">
                                Utilizador: <strong style="color:var(--texto);"><?php echo e($preRegisto->utilizador_consulta); ?></strong>
                                <span style="margin:0 8px;">|</span>
                                Protocolo: <strong style="color:var(--texto);"><?php echo e($preRegisto->codigo_protocolo); ?></strong>
                            </div>

                            <form method="POST" action="<?php echo e(route('pre-registo.actualizar')); ?>" novalidate>
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="codigo_protocolo" value="<?php echo e($preRegisto->codigo_protocolo); ?>">

                                <div class="reg-step-title-wrap">
                                    <h2 class="reg-step-title">Dados pessoais</h2>
                                    <p class="reg-step-desc">Os seus dados de identificação.</p>
                                </div>

                                <div class="reg-grid">
                                    <div class="reg-col-full">
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Nome completo','for' => 'nome_completo','obrigatorio' => true,'erro' => $errors->first('nome_completo')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nome completo','for' => 'nome_completo','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('nome_completo'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('nome_completo') ? 'is-invalid' : ''); ?>" id="nome_completo" name="nome_completo" type="text" value="<?php echo e(old('nome_completo', $preRegisto->nome_completo)); ?>" required autocomplete="name">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Data de nascimento','for' => 'data_nascimento','opcional' => true,'erro' => $errors->first('data_nascimento')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Data de nascimento','for' => 'data_nascimento','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('data_nascimento'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('data_nascimento') ? 'is-invalid' : ''); ?>" id="data_nascimento" name="data_nascimento" type="date" value="<?php echo e(old('data_nascimento', optional($preRegisto->data_nascimento)->format('Y-m-d'))); ?>" autocomplete="bday">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Sexo','for' => 'sexo','opcional' => true,'erro' => $errors->first('sexo')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Sexo','for' => 'sexo','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('sexo'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <select class="campo-input campo-select <?php echo e($errors->has('sexo') ? 'is-invalid' : ''); ?>" id="sexo" name="sexo">
                                                <option value="">Seleccione</option>
                                                <option value="M" <?php if(old('sexo', $preRegisto->sexo)==='M'): echo 'selected'; endif; ?>>Masculino</option>
                                                <option value="F" <?php if(old('sexo', $preRegisto->sexo)==='F'): echo 'selected'; endif; ?>>Feminino</option>
                                            </select>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Tipo de documento','for' => 'tipo_documento','opcional' => true,'erro' => $errors->first('tipo_documento')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Tipo de documento','for' => 'tipo_documento','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('tipo_documento'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <select class="campo-input campo-select <?php echo e($errors->has('tipo_documento') ? 'is-invalid' : ''); ?>" id="tipo_documento" name="tipo_documento">
                                                <option value="">Seleccione</option>
                                                <option value="BI" <?php if(old('tipo_documento', $preRegisto->tipo_documento)==='BI'): echo 'selected'; endif; ?>>BI</option>
                                                <option value="DIRE" <?php if(old('tipo_documento', $preRegisto->tipo_documento)==='DIRE'): echo 'selected'; endif; ?>>DIRE</option>
                                                <option value="Carta de condução" <?php if(old('tipo_documento', $preRegisto->tipo_documento)==='Carta de condução'): echo 'selected'; endif; ?>>Carta de condução</option>
                                            </select>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Número do documento','for' => 'numero_documento','opcional' => true,'erro' => $errors->first('numero_documento')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Número do documento','for' => 'numero_documento','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('numero_documento'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('numero_documento') ? 'is-invalid' : ''); ?>" id="numero_documento" name="numero_documento" type="text" value="<?php echo e(old('numero_documento', $preRegisto->numero_documento)); ?>">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Telefone','for' => 'telefone','opcional' => true,'erro' => $errors->first('telefone'),'ajuda' => 'Ex.: 84 123 4567']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Telefone','for' => 'telefone','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('telefone')),'ajuda' => 'Ex.: 84 123 4567']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <div class="campo-prefixo-wrap">
                                                <span class="campo-prefixo">+258</span>
                                                <input class="campo-input <?php echo e($errors->has('telefone') ? 'is-invalid' : ''); ?>" id="telefone" name="telefone" type="tel" inputmode="numeric" value="<?php echo e(old('telefone', $preRegisto->telefone)); ?>" autocomplete="tel" placeholder="84 123 4567">
                                            </div>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Email','for' => 'email','opcional' => true,'erro' => $errors->first('email')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Email','for' => 'email','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('email'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>" id="email" name="email" type="email" value="<?php echo e(old('email', $preRegisto->email)); ?>" autocomplete="email">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div class="reg-col-full">
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Morada','for' => 'morada','opcional' => true,'erro' => $errors->first('morada')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Morada','for' => 'morada','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('morada'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('morada') ? 'is-invalid' : ''); ?>" id="morada" name="morada" type="text" value="<?php echo e(old('morada', $preRegisto->morada)); ?>" autocomplete="street-address">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                </div>

                                <div class="reg-step-title-wrap" style="margin-top:24px;">
                                    <h2 class="reg-step-title">Curso e acesso</h2>
                                    <p class="reg-step-desc">Pode actualizar o curso e os dados de acesso.</p>
                                </div>

                                <div class="reg-grid">
                                    <div class="reg-col-full">
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Curso','for' => 'curso_id','obrigatorio' => true,'erro' => $errors->first('curso_id')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Curso','for' => 'curso_id','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('curso_id'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <select class="campo-input campo-select <?php echo e($errors->has('curso_id') ? 'is-invalid' : ''); ?>" id="curso_id" name="curso_id" required>
                                                <option value="">Seleccione o curso</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($cursos ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($curso->id); ?>" <?php if((string)old('curso_id', $preRegisto->curso_id)===(string)$curso->id): echo 'selected'; endif; ?>><?php echo e($curso->nome); ?> (<?php echo e($curso->codigo); ?>)</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Regime','for' => 'regime','opcional' => true,'erro' => $errors->first('regime')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Regime','for' => 'regime','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('regime'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <select class="campo-input campo-select <?php echo e($errors->has('regime') ? 'is-invalid' : ''); ?>" id="regime" name="regime">
                                                <option value="">Seleccione</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($regimes ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $regime): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($regime); ?>" <?php if(old('regime', $preRegisto->regime)===$regime): echo 'selected'; endif; ?>><?php echo e($regime); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Centro','for' => 'centro','opcional' => true,'erro' => $errors->first('centro')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Centro','for' => 'centro','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('centro'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <select class="campo-input campo-select <?php echo e($errors->has('centro') ? 'is-invalid' : ''); ?>" id="centro" name="centro">
                                                <option value="">Seleccione</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($centros ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $centro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($centro); ?>" <?php if(old('centro', $preRegisto->centro)===$centro): echo 'selected'; endif; ?>><?php echo e($centro); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div class="reg-col-full">
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Utilizador','for' => 'utilizador_consulta','obrigatorio' => true,'erro' => $errors->first('utilizador_consulta'),'ajuda' => 'Pode alterar o utilizador, se necessário.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Utilizador','for' => 'utilizador_consulta','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('utilizador_consulta')),'ajuda' => 'Pode alterar o utilizador, se necessário.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('utilizador_consulta') ? 'is-invalid' : ''); ?>" id="utilizador_consulta" name="utilizador_consulta" type="text" value="<?php echo e(old('utilizador_consulta', $preRegisto->utilizador_consulta)); ?>" required autocomplete="username">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Nova palavra-passe','for' => 'senha','opcional' => true,'erro' => $errors->first('senha'),'ajuda' => 'Deixe em branco para manter a palavra-passe actual.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nova palavra-passe','for' => 'senha','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('senha')),'ajuda' => 'Deixe em branco para manter a palavra-passe actual.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('senha') ? 'is-invalid' : ''); ?>" id="senha" name="senha" type="password" autocomplete="new-password">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalbb105f7b49c0e9718212460adae840e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb105f7b49c0e9718212460adae840e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Confirmar nova palavra-passe','for' => 'senha_confirmation','opcional' => true,'erro' => $errors->first('senha_confirmation')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Confirmar nova palavra-passe','for' => 'senha_confirmation','opcional' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('senha_confirmation'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('senha_confirmation') ? 'is-invalid' : ''); ?>" id="senha_confirmation" name="senha_confirmation" type="password" autocomplete="new-password">
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $attributes = $__attributesOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__attributesOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb105f7b49c0e9718212460adae840e0)): ?>
<?php $component = $__componentOriginalbb105f7b49c0e9718212460adae840e0; ?>
<?php unset($__componentOriginalbb105f7b49c0e9718212460adae840e0); ?>
<?php endif; ?>
                                    </div>
                                </div>

                                <div class="reg-acoes">
                                    <div>
                                        <button type="submit" form="form-sair-consulta" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; background:transparent; color:var(--texto); font-weight:600; cursor:pointer;">Sair</button>
                                    </div>
                                    <div class="reg-acoes-direita" style="flex-wrap:wrap;">
                                        <button type="submit" form="form-ficha" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; background:transparent; color:var(--texto); font-weight:600; cursor:pointer;">Ver ficha</button>
                                        <a href="<?php echo e(route('pre-registo.ficha.descarregar')); ?>" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; background:transparent; color:var(--texto); font-weight:600; text-decoration:none;">Descarregar PDF</a>
                                        <?php if (isset($component)) { $__componentOriginal064d46e3c10a910bd837a8698fda0d60 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal064d46e3c10a910bd837a8698fda0d60 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.botao','data' => ['variante' => 'principal','tipo' => 'submit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('botao'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variante' => 'principal','tipo' => 'submit']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Guardar alterações <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal064d46e3c10a910bd837a8698fda0d60)): ?>
<?php $attributes = $__attributesOriginal064d46e3c10a910bd837a8698fda0d60; ?>
<?php unset($__attributesOriginal064d46e3c10a910bd837a8698fda0d60); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal064d46e3c10a910bd837a8698fda0d60)): ?>
<?php $component = $__componentOriginal064d46e3c10a910bd837a8698fda0d60; ?>
<?php unset($__componentOriginal064d46e3c10a910bd837a8698fda0d60); ?>
<?php endif; ?>
                                    </div>
                                </div>
                            </form>

                            <form method="POST" action="<?php echo e(route('pre-registo.ficha')); ?>" target="_blank" id="form-ficha" style="display:none;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="codigo_protocolo" value="<?php echo e($preRegisto->codigo_protocolo); ?>">
                            </form>
                            <form method="POST" action="<?php echo e(route('pre-registo.sair')); ?>" id="form-sair-consulta" style="display:none;">
                                <?php echo csrf_field(); ?>
                            </form>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/auth/consulta-pre-registo.blade.php ENDPATH**/ ?>