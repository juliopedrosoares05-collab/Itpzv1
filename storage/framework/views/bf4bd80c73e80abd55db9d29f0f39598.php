<?php if (isset($component)) { $__componentOriginal1e6834b7596effc838ab3adb1475b477 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e6834b7596effc838ab3adb1475b477 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.guest','data' => ['title' => 'Registo de Novo Estudante']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.guest'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Registo de Novo Estudante']); ?>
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
                    <h1 class="reg-title">Registo de Novo Estudante</h1>
                    <p class="reg-subtitle">Preencha os seus dados em 2 passos. A Secretaria do ITPZ irá confirmar o seu registo.</p>
                </div>

                <div class="reg-card">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                        <div class="reg-card-watermark" aria-hidden="true">
                            <img src="<?php echo e(asset(config('instituto.logotipo'))); ?>" alt="">
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="reg-card-body">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                            <div class="alert alert-danger" role="alert" style="margin-bottom:18px;">
                                <div><strong>Erro:</strong> Verifique os campos indicados e tente novamente.</div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div id="passos-indicador">
                            <?php if (isset($component)) { $__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.passos','data' => ['passo' => 1,'total' => 2,'etapas' => ['Dados pessoais', 'Curso e acesso']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('passos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['passo' => 1,'total' => 2,'etapas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Dados pessoais', 'Curso e acesso'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec)): ?>
<?php $attributes = $__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec; ?>
<?php unset($__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec)): ?>
<?php $component = $__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec; ?>
<?php unset($__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec); ?>
<?php endif; ?>
                        </div>
                        <div id="passos-indicador-2" style="display:none;">
                            <?php if (isset($component)) { $__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.passos','data' => ['passo' => 2,'total' => 2,'etapas' => ['Dados pessoais', 'Curso e acesso']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('passos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['passo' => 2,'total' => 2,'etapas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Dados pessoais', 'Curso e acesso'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec)): ?>
<?php $attributes = $__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec; ?>
<?php unset($__attributesOriginal2fdd89cf97aa3431c76e49e872dde7ec); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec)): ?>
<?php $component = $__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec; ?>
<?php unset($__componentOriginal2fdd89cf97aa3431c76e49e872dde7ec); ?>
<?php endif; ?>
                        </div>

                        <form method="POST" action="<?php echo e(route('novo-estudante.store')); ?>" id="form-registo-estudante" novalidate>
                            <?php echo csrf_field(); ?>
                            <div style="position:absolute; left:-9999px; top:auto; width:1px; height:1px; overflow:hidden;" aria-hidden="true" tabindex="-1">
                                <label for="website">Website</label>
                                <input type="text" name="website" id="website" value="" autocomplete="off" tabindex="-1">
                            </div>

                            <div class="reg-step is-active" data-step="1">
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

                                            <input class="campo-input <?php echo e($errors->has('nome_completo') ? 'is-invalid' : ''); ?>" id="nome_completo" name="nome_completo" type="text" value="<?php echo e(old('nome_completo')); ?>" required autocomplete="name" placeholder="Ex.: Maria João Sitoe" aria-invalid="<?php echo e($errors->has('nome_completo') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('nome_completo') ? 'nome_completo-erro' : ''); ?>">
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

                                            <input class="campo-input <?php echo e($errors->has('data_nascimento') ? 'is-invalid' : ''); ?>" id="data_nascimento" name="data_nascimento" type="date" value="<?php echo e(old('data_nascimento')); ?>" autocomplete="bday" aria-invalid="<?php echo e($errors->has('data_nascimento') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('data_nascimento') ? 'data_nascimento-erro' : ''); ?>">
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

                                            <select class="campo-input campo-select <?php echo e($errors->has('sexo') ? 'is-invalid' : ''); ?>" id="sexo" name="sexo" aria-invalid="<?php echo e($errors->has('sexo') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('sexo') ? 'sexo-erro' : ''); ?>">
                                                <option value="">Seleccione</option>
                                                <option value="M" <?php if(old('sexo')==='M'): echo 'selected'; endif; ?>>Masculino</option>
                                                <option value="F" <?php if(old('sexo')==='F'): echo 'selected'; endif; ?>>Feminino</option>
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

                                            <select class="campo-input campo-select <?php echo e($errors->has('tipo_documento') ? 'is-invalid' : ''); ?>" id="tipo_documento" name="tipo_documento" aria-invalid="<?php echo e($errors->has('tipo_documento') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('tipo_documento') ? 'tipo_documento-erro' : ''); ?>">
                                                <option value="">Seleccione</option>
                                                <option value="BI" <?php if(old('tipo_documento')==='BI'): echo 'selected'; endif; ?>>BI</option>
                                                <option value="DIRE" <?php if(old('tipo_documento')==='DIRE'): echo 'selected'; endif; ?>>DIRE</option>
                                                <option value="Carta de condução" <?php if(old('tipo_documento')==='Carta de condução'): echo 'selected'; endif; ?>>Carta de condução</option>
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

                                            <input class="campo-input <?php echo e($errors->has('numero_documento') ? 'is-invalid' : ''); ?>" id="numero_documento" name="numero_documento" type="text" value="<?php echo e(old('numero_documento')); ?>" placeholder="Ex.: 000000000A" aria-invalid="<?php echo e($errors->has('numero_documento') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('numero_documento') ? 'numero_documento-erro' : ''); ?>">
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
                                                <input class="campo-input <?php echo e($errors->has('telefone') ? 'is-invalid' : ''); ?>" id="telefone" name="telefone" type="tel" inputmode="numeric" value="<?php echo e(old('telefone')); ?>" autocomplete="tel" placeholder="84 123 4567" aria-invalid="<?php echo e($errors->has('telefone') ? 'true' : 'false'); ?>" aria-describedby="telefone-ajuda<?php echo e($errors->has('telefone') ? ' telefone-erro' : ''); ?>">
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

                                            <input class="campo-input <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>" id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" autocomplete="email" placeholder="exemplo@email.com" aria-invalid="<?php echo e($errors->has('email') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('email') ? 'email-erro' : ''); ?>">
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

                                            <input class="campo-input <?php echo e($errors->has('morada') ? 'is-invalid' : ''); ?>" id="morada" name="morada" type="text" value="<?php echo e(old('morada')); ?>" autocomplete="street-address" placeholder="Bairro, rua, localidade" aria-invalid="<?php echo e($errors->has('morada') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('morada') ? 'morada-erro' : ''); ?>">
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
                                    <div></div>
                                    <div class="reg-acoes-direita">
                                        <?php if (isset($component)) { $__componentOriginal064d46e3c10a910bd837a8698fda0d60 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal064d46e3c10a910bd837a8698fda0d60 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.botao','data' => ['variante' => 'principal','tipo' => 'button','id' => 'btn-proximo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('botao'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variante' => 'principal','tipo' => 'button','id' => 'btn-proximo']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Próximo <span aria-hidden="true">→</span> <?php echo $__env->renderComponent(); ?>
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
                            </div>

                            <div class="reg-step" data-step="2" style="display:none;">
                                <div class="reg-step-title-wrap">
                                    <h2 class="reg-step-title">Curso e acesso</h2>
                                    <p class="reg-step-desc">Escolha o curso e defina o seu utilizador e palavra-passe para acompanhar o pedido.</p>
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

                                            <select class="campo-input campo-select <?php echo e($errors->has('curso_id') ? 'is-invalid' : ''); ?>" id="curso_id" name="curso_id" required aria-invalid="<?php echo e($errors->has('curso_id') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('curso_id') ? 'curso_id-erro' : ''); ?>">
                                                <option value="">Seleccione o curso</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($curso->id); ?>" <?php if((string)old('curso_id')===(string)$curso->id): echo 'selected'; endif; ?>><?php echo e($curso->nome); ?> (<?php echo e($curso->codigo); ?>)</option>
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

                                            <select class="campo-input campo-select <?php echo e($errors->has('regime') ? 'is-invalid' : ''); ?>" id="regime" name="regime" aria-invalid="<?php echo e($errors->has('regime') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('regime') ? 'regime-erro' : ''); ?>">
                                                <option value="">Seleccione</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($regimes ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $regime): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($regime); ?>" <?php if(old('regime')===$regime): echo 'selected'; endif; ?>><?php echo e($regime); ?></option>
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

                                            <select class="campo-input campo-select <?php echo e($errors->has('centro') ? 'is-invalid' : ''); ?>" id="centro" name="centro" aria-invalid="<?php echo e($errors->has('centro') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('centro') ? 'centro-erro' : ''); ?>">
                                                <option value="">Seleccione</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ($centros ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $centro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <option value="<?php echo e($centro); ?>" <?php if(old('centro', ($centros->first() ?? 'Mocuba'))===$centro): echo 'selected'; endif; ?>><?php echo e($centro); ?></option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Utilizador','for' => 'utilizador_consulta','obrigatorio' => true,'erro' => $errors->first('utilizador_consulta'),'ajuda' => 'Ex.: julio.sitoe (mínimo 4 caracteres). Vai usar este utilizador para consultar o seu pedido.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Utilizador','for' => 'utilizador_consulta','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('utilizador_consulta')),'ajuda' => 'Ex.: julio.sitoe (mínimo 4 caracteres). Vai usar este utilizador para consultar o seu pedido.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('utilizador_consulta') ? 'is-invalid' : ''); ?>" id="utilizador_consulta" name="utilizador_consulta" type="text" value="<?php echo e(old('utilizador_consulta')); ?>" required autocomplete="username" placeholder="Ex.: julio" aria-invalid="<?php echo e($errors->has('utilizador_consulta') ? 'true' : 'false'); ?>" aria-describedby="utilizador_consulta-ajuda<?php echo e($errors->has('utilizador_consulta') ? ' utilizador_consulta-erro' : ''); ?>">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Palavra-passe','for' => 'senha','obrigatorio' => true,'erro' => $errors->first('senha'),'ajuda' => 'Mínimo 8 caracteres. Guarde esta palavra-passe.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Palavra-passe','for' => 'senha','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('senha')),'ajuda' => 'Mínimo 8 caracteres. Guarde esta palavra-passe.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('senha') ? 'is-invalid' : ''); ?>" id="senha" name="senha" type="password" required autocomplete="new-password" aria-invalid="<?php echo e($errors->has('senha') ? 'true' : 'false'); ?>" aria-describedby="senha-ajuda<?php echo e($errors->has('senha') ? ' senha-erro' : ''); ?>">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.campo','data' => ['label' => 'Confirmar palavra-passe','for' => 'senha_confirmation','obrigatorio' => true,'erro' => $errors->first('senha_confirmation')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('campo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Confirmar palavra-passe','for' => 'senha_confirmation','obrigatorio' => true,'erro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('senha_confirmation'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                            <input class="campo-input <?php echo e($errors->has('senha_confirmation') ? 'is-invalid' : ''); ?>" id="senha_confirmation" name="senha_confirmation" type="password" required autocomplete="new-password" aria-invalid="<?php echo e($errors->has('senha_confirmation') ? 'true' : 'false'); ?>" aria-describedby="<?php echo e($errors->has('senha_confirmation') ? 'senha_confirmation-erro' : ''); ?>">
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

                                <div class="reg-resumo-box">
                                    <div class="reg-resumo-box-head">
                                        <div>
                                            <h3>Resumo dos dados</h3>
                                            <p>Confirme os dados antes de enviar.</p>
                                        </div>
                                    </div>

                                    <div style="display:grid; gap:16px;">
                                        <div class="reg-resumo-bloco">
                                            <div class="reg-resumo-head">
                                                <p>Dados pessoais</p>
                                                <button type="button" class="reg-link-editar" data-editar-passo="1">Editar</button>
                                            </div>
                                            <dl class="reg-resumo">
                                                <div><dt>Nome completo</dt><dd id="resumo-nome_completo">-</dd></div>
                                                <div><dt>Data de nascimento</dt><dd id="resumo-data_nascimento">-</dd></div>
                                                <div><dt>Sexo</dt><dd id="resumo-sexo">-</dd></div>
                                                <div><dt>Tipo de documento</dt><dd id="resumo-tipo_documento">-</dd></div>
                                                <div><dt>Número do documento</dt><dd id="resumo-numero_documento">-</dd></div>
                                                <div><dt>Telefone</dt><dd id="resumo-telefone">-</dd></div>
                                                <div><dt>Email</dt><dd id="resumo-email">-</dd></div>
                                                <div><dt>Morada</dt><dd id="resumo-morada">-</dd></div>
                                            </dl>
                                        </div>
                                        <div class="reg-resumo-bloco">
                                            <div class="reg-resumo-head">
                                                <p>Curso e acesso</p>
                                                <button type="button" class="reg-link-editar" data-editar-passo="2">Editar</button>
                                            </div>
                                            <dl class="reg-resumo">
                                                <div><dt>Curso</dt><dd id="resumo-curso_id">-</dd></div>
                                                <div><dt>Regime</dt><dd id="resumo-regime">-</dd></div>
                                                <div><dt>Centro</dt><dd id="resumo-centro">-</dd></div>
                                                <div><dt>Utilizador</dt><dd id="resumo-utilizador_consulta">-</dd></div>
                                                <div><dt>Palavra-passe</dt><dd id="resumo-senha">-</dd></div>
                                            </dl>
                                        </div>
                                    </div>
                                </div>

                                <div class="reg-acoes">
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginal064d46e3c10a910bd837a8698fda0d60 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal064d46e3c10a910bd837a8698fda0d60 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.botao','data' => ['variante' => 'secundario','tipo' => 'button','id' => 'btn-voltar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('botao'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variante' => 'secundario','tipo' => 'button','id' => 'btn-voltar']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Voltar <?php echo $__env->renderComponent(); ?>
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
                                    <div class="reg-acoes-direita">
                                        <?php if (isset($component)) { $__componentOriginal064d46e3c10a910bd837a8698fda0d60 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal064d46e3c10a910bd837a8698fda0d60 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.botao','data' => ['variante' => 'principal','tipo' => 'submit','id' => 'btn-enviar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('botao'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variante' => 'principal','tipo' => 'submit','id' => 'btn-enviar']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Enviar registo <?php echo $__env->renderComponent(); ?>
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
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            var form = document.getElementById('form-registo-estudante');
            if (!form) return;
            var step1 = form.querySelector('[data-step="1"]');
            var step2 = form.querySelector('[data-step="2"]');
            var ind1 = document.getElementById('passos-indicador');
            var ind2 = document.getElementById('passos-indicador-2');
            var btnProximo = document.getElementById('btn-proximo');
            var btnVoltar = document.getElementById('btn-voltar');
            var btnEnviar = document.getElementById('btn-enviar');
            var submitting = false;

            function showStep(n) {
                step1.style.display = n === 1 ? 'block' : 'none';
                step2.style.display = n === 2 ? 'block' : 'none';
                ind1.style.display = n === 1 ? 'block' : 'none';
                ind2.style.display = n === 2 ? 'block' : 'none';
                if (n === 2) fillSummary();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function getVal(id) {
                var el = document.getElementById(id);
                return el ? el.value.trim() : '';
            }
            function getLabel(id) {
                var el = document.getElementById(id);
                if (!el) return '-';
                if (el.tagName === 'SELECT') {
                    var opt = el.options[el.selectedIndex];
                    return opt && opt.value ? opt.text.trim() : '-';
                }
                return el.value.trim() || '-';
            }
            function setText(id, value) {
                var el = document.getElementById(id);
                if (el) el.textContent = value || '-';
            }

            function fillSummary() {
                setText('resumo-nome_completo', getVal('nome_completo') || '-');
                setText('resumo-data_nascimento', getVal('data_nascimento') || '-');
                var sexo = getVal('sexo');
                setText('resumo-sexo', sexo === 'M' ? 'Masculino' : (sexo === 'F' ? 'Feminino' : '-'));
                setText('resumo-tipo_documento', getLabel('tipo_documento'));
                setText('resumo-numero_documento', getVal('numero_documento') || '-');
                var tel = getVal('telefone');
                setText('resumo-telefone', tel ? '+258 ' + tel : '-');
                setText('resumo-email', getVal('email') || '-');
                setText('resumo-morada', getVal('morada') || '-');
                setText('resumo-curso_id', getLabel('curso_id'));
                setText('resumo-regime', getLabel('regime'));
                setText('resumo-centro', getLabel('centro'));
                setText('resumo-utilizador_consulta', getVal('utilizador_consulta') || '-');
                setText('resumo-senha', getVal('senha') ? 'Definida' : '-');
            }

            function clearClientErrors() {
                form.querySelectorAll('.campo-erro-cliente').forEach(function (el) { el.remove(); });
                form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); el.setAttribute('aria-invalid', 'false'); });
            }

            function showClientError(input, message) {
                if (!input) return;
                input.classList.add('is-invalid');
                input.setAttribute('aria-invalid', 'true');
                var wrap = input.closest('.campo');
                if (!wrap) return;
                if (wrap.querySelector('.campo-erro-cliente')) return;
                var p = document.createElement('p');
                p.className = 'campo-erro campo-erro-cliente';
                p.setAttribute('role', 'alert');
                p.innerHTML = '<span class="campo-erro-icone" aria-hidden="true">!</span><span><span class="sr-only">Erro: </span>' + message + '</span>';
                wrap.appendChild(p);
            }

            function validateStep1() {
                clearClientErrors();
                var nome = document.getElementById('nome_completo');
                if (!nome.value.trim()) {
                    showClientError(nome, 'Indique o nome completo.');
                    nome.focus();
                    return false;
                }
                return true;
            }

            function validateStep2() {
                clearClientErrors();
                var curso = document.getElementById('curso_id');
                var utilizador = document.getElementById('utilizador_consulta');
                var senha = document.getElementById('senha');
                var senha2 = document.getElementById('senha_confirmation');
                if (!curso.value) {
                    showClientError(curso, 'Seleccione o curso.');
                    curso.focus();
                    return false;
                }
                if (!utilizador.value.trim()) {
                    showClientError(utilizador, 'Escolha um utilizador para acesso.');
                    utilizador.focus();
                    return false;
                }
                if (utilizador.value.trim().length < 4) {
                    showClientError(utilizador, 'O utilizador deve ter pelo menos 4 caracteres.');
                    utilizador.focus();
                    return false;
                }
                if (!senha.value) {
                    showClientError(senha, 'Defina uma palavra-passe.');
                    senha.focus();
                    return false;
                }
                if (senha.value.length < 8) {
                    showClientError(senha, 'A palavra-passe deve ter pelo menos 8 caracteres.');
                    senha.focus();
                    return false;
                }
                if (!senha2.value) {
                    showClientError(senha2, 'Confirme a palavra-passe.');
                    senha2.focus();
                    return false;
                }
                if (senha.value !== senha2.value) {
                    showClientError(senha2, 'A confirmação da palavra-passe não corresponde.');
                    senha2.focus();
                    return false;
                }
                return true;
            }

            if (btnProximo) btnProximo.addEventListener('click', function () {
                if (validateStep1()) showStep(2);
            });
            if (btnVoltar) btnVoltar.addEventListener('click', function () { clearClientErrors(); showStep(1); });

            form.querySelectorAll('[data-editar-passo]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    clearClientErrors();
                    showStep(parseInt(btn.getAttribute('data-editar-passo'), 10));
                });
            });

            form.addEventListener('submit', function (e) {
                if (submitting) {
                    e.preventDefault();
                    return;
                }
                if (step1.style.display !== 'none') {
                    e.preventDefault();
                    if (validateStep1()) showStep(2);
                    return;
                }
                if (!validateStep2()) {
                    e.preventDefault();
                    return;
                }
                submitting = true;
                if (btnEnviar) {
                    btnEnviar.disabled = true;
                    btnEnviar.textContent = 'A enviar...';
                    btnEnviar.style.opacity = '0.75';
                }
            });

            var initialStep = <?php echo e(($errors->has('curso_id') || $errors->has('regime') || $errors->has('centro') || $errors->has('utilizador_consulta') || $errors->has('senha') || $errors->has('senha_confirmation')) ? 2 : 1); ?>;
            showStep(initialStep);
        })();
    </script>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/auth/novo-estudante.blade.php ENDPATH**/ ?>