<?php if (isset($component)) { $__componentOriginal1e6834b7596effc838ab3adb1475b477 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e6834b7596effc838ab3adb1475b477 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.guest','data' => ['title' => 'Entrar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.guest'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Entrar']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="login-wrap">
        <div class="login-card-outer">
            <div class="login-stack">
                <div class="login-card">
                    <h1 class="login-title">Sistema de Gestão do <?php echo e(config('instituto.sigla', 'ITPZ')); ?></h1>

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

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                        <div class="login-alert login-alert-success" role="status">
                            <?php echo e(session('status')); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="login-alert login-alert-error" role="alert">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form method="POST" action="<?php echo e(route('login.store')); ?>" class="login-form" id="login-form" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="login-field">
                            <label for="utilizador" class="login-label">Utilizador</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                <input
                                    id="utilizador"
                                    name="utilizador"
                                    type="text"
                                    class="login-input"
                                    value="<?php echo e(old('utilizador')); ?>"
                                    placeholder="Número de estudante ou de funcionário"
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    required
                                    autofocus
                                    aria-label="Utilizador"
                                    title="Número de estudante ou de funcionário (com ou sem pontos)"
                                >
                            </div>
                            <p class="login-help">Use o número de estudante ou de funcionário (com ou sem pontos).</p>
                        </div>

                        <div class="login-field">
                            <label for="password" class="login-label">Senha</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="login-input"
                                    placeholder="Introduza a sua senha"
                                    autocomplete="current-password"
                                    required
                                    aria-label="Senha"
                                >
                            </div>
                        </div>

                        <div class="login-actions">
                            <button type="submit" class="login-btn" id="btn-autenticar">Autenticar</button>

                            <div class="login-links">
                                <button type="button" class="login-link login-link-secondary" id="abrir-esqueci-senha">Esqueci a senha</button>
                            </div>
                        </div>
                    </form>

                    <hr class="login-divider">

                    <div class="login-footer">
                        <p class="login-footer-main"><?php echo e(now()->year); ?> | <?php echo e(config('instituto.sigla', 'ITPZ')); ?></p>
                        <p class="login-footer-sub">&copy; Sistema de Gestão do <?php echo e(config('instituto.sigla', 'ITPZ')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="login-loading" class="login-loading" aria-hidden="true">
        <div class="login-loading-box">
            <p class="login-loading-text">A entrar...</p>
            <div class="login-dots" aria-hidden="true">
                <span></span><span></span><span></span><span></span>
            </div>
        </div>
    </div>

<dialog id="modal-esqueci-senha" class="login-modal" aria-labelledby="titulo-esqueci-senha">
        <div class="login-modal-inner">
            <div class="login-modal-header">
                <h2 class="login-modal-title" id="titulo-esqueci-senha">Esqueci a senha</h2>
                <button type="button" class="login-modal-close" data-close-dialog="modal-esqueci-senha" aria-label="Fechar">&times;</button>
            </div>
            <div class="login-modal-body">
                <p>Por motivos de segurança, a redefinição da senha é feita pela <strong>Secretaria Académica</strong>.</p>
                <p>Dirija-se à Secretaria com o seu documento de identificação (ou número de estudante/funcionário) para solicitar a reposição da senha.</p>
            </div>
            <div class="login-modal-footer">
                <button type="button" class="login-btn-secondary" data-close-dialog="modal-esqueci-senha">Fechar</button>
            </div>
        </div>
    </dialog>

    <script>
        (function () {
            var form = document.getElementById('login-form');
            var loading = document.getElementById('login-loading');
            var btn = document.getElementById('btn-autenticar');

            if (form && loading) {
                form.addEventListener('submit', function () {
                    if (form.checkValidity()) {
                        loading.classList.add('is-visible');
                        loading.setAttribute('aria-hidden', 'false');
                        if (btn) {
                            btn.disabled = true;
                        }
                    }
                });
            }

            function abrir(id) {
                var d = document.getElementById(id);
                if (d && typeof d.showModal === 'function') {
                    d.showModal();
                }
            }

            function fechar(id) {
                var d = document.getElementById(id);
                if (d && typeof d.close === 'function') {
                    d.close();
                }
            }

            var btnEsqueci = document.getElementById('abrir-esqueci-senha');
            if (btnEsqueci) btnEsqueci.addEventListener('click', function () { abrir('modal-esqueci-senha'); });

            document.querySelectorAll('[data-close-dialog]').forEach(function (el) {
                el.addEventListener('click', function () {
                    fechar(el.getAttribute('data-close-dialog'));
                });
            });

            ['modal-esqueci-senha'].forEach(function (id) {
                var d = document.getElementById(id);
                if (!d) return;
                d.addEventListener('click', function (e) {
                    var rect = d.getBoundingClientRect();
                    var inside = rect.top <= e.clientY && e.clientY <= rect.bottom && rect.left <= e.clientX && e.clientX <= rect.right;
                    if (!inside) d.close();
                });
            });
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/auth/login.blade.php ENDPATH**/ ?>