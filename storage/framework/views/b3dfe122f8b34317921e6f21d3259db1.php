<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $user = auth()->user();
    $homeUrl = route('painel');
    $nome = $user?->nome ?? 'Utilizador';
    $partes = preg_split('/\s+/', trim($nome)) ?: [];
    $iniciais = strtoupper(mb_substr($partes[0] ?? 'U', 0, 1) . mb_substr($partes[count($partes) - 1] ?? '', 0, 1));
    if (mb_strlen($iniciais) < 2) { $iniciais = strtoupper(mb_substr($nome, 0, 2)); }
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Painel'); ?> - <?php echo e(config('instituto.sigla', 'ITPZ')); ?></title>
    <script>(function(){document.documentElement.setAttribute('data-tema','claro');})();</script>
    <link rel="stylesheet" href="<?php echo e(asset('css/app-tema.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body data-perfil="<?php echo e($user?->perfilActual() ?? ''); ?>">
    <header class="app-topbar">
        <div class="app-topbar-inner">
            <button type="button" class="app-menu-toggle" id="app-menu-toggle" aria-controls="app-sidebar" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Menu</span>
            </button>
            <a href="<?php echo e($homeUrl); ?>" class="app-brand">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo')))): ?>
                    <img src="<?php echo e(asset(config('instituto.logotipo'))); ?>" alt="Logótipo <?php echo e(config('instituto.sigla')); ?>" class="app-brand-logo" width="36" height="36">
                <?php else: ?>
                    <div class="app-brand-fallback" aria-hidden="true"><?php echo e(config('instituto.sigla', 'ITPZ')); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="app-brand-text">
                    <span class="app-brand-name"><?php echo e(config('instituto.nome')); ?></span>
                    <span class="app-brand-sub">Mocuba, Zambézia</span>
                </div>
            </a>

            <div class="app-user">
                <div class="app-avatar" aria-hidden="true"><?php echo e($iniciais); ?></div>
                <div class="app-user-meta">
                    <span class="app-user-name"><?php echo e($nome); ?></span>
                    <span class="app-user-role"><?php echo e($user?->perfilLabel()); ?></span>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="app-logout">
                        <svg class="app-logout-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 17l5-5-5-5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12H9"/></svg>
                        <span>Sair</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="app-overlay" id="app-overlay"></div>

    <div class="app-shell">
        <aside class="app-sidebar" id="app-sidebar" aria-label="Menu lateral">
            <div class="app-sidebar-inner">
                <nav aria-label="Menu principal">
                    <div class="app-menu-group">
                        <p class="app-menu-group-label">Painel</p>
                        <ul class="app-menu-list">
                            <li>
                                <a href="<?php echo e(route('painel')); ?>" class="app-menu-item <?php echo e(request()->routeIs('painel') ? 'is-active' : ''); ?>">
                                    <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75V21h13.5V9.75"/></svg>
                                    <span>Painel</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','secretaria','direcao','professor'])): ?>
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Académico</p>
                            <ul class="app-menu-list">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','secretaria','direcao'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('anos-lectivos.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('anos-lectivos.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                                            <span>Anos lectivos</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('cursos.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('cursos.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.5c-1.5-1-3.75-1.5-6-1.5s-4.5.5-6 1.5a12.083 12.083 0 01-.16-9.922L12 14z"/></svg>
                                            <span>Cursos</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','secretaria'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('disciplinas.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('disciplinas.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            <span>Disciplinas</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','secretaria','direcao'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('turmas.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('turmas.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a4 4 0 015-3.87M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Turmas</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','secretaria'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('pre-registos.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('pre-registos.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Pré-registos</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('janelas-inscricao.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('janelas-inscricao.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10m-12 9h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z"/></svg>
                                            <span>Janelas de inscrição</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','secretaria','direcao'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('estudantes.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('estudantes.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                            <span>Estudantes</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('matriculas.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('matriculas.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                            <span>Matrículas</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <li>
                                    <a href="<?php echo e(route('avaliacoes.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('avaliacoes.*') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Avaliações</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','tesouraria','secretaria','direcao'])): ?>
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Financeiro</p>
                            <ul class="app-menu-list">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','tesouraria'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('financeiro.tipos-emolumento.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('financeiro.tipos-emolumento.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                                            <span>Tipos de emolumento</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('financeiro.tabelas-precos.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('financeiro.tabelas-precos.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            <span>Tabela de preços</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <li>
                                    <a href="<?php echo e(route('financeiro.cobrancas.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('financeiro.cobrancas.*') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        <span>Cobranças</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('financeiro.recibos.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('financeiro.recibos.*') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14h6m-6-4h6M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                                        <span>Recibos</span>
                                    </a>
                                </li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasAnyRole(['administrador','tesouraria','direcao'])): ?>
                                    <li>
                                        <a href="<?php echo e(route('financeiro.relatorios.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('financeiro.relatorios.*') ? 'is-active' : ''); ?>">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16V9m4 7v-4m4 4V7"/></svg>
                                            <span>Relatórios financeiros</span>
                                        </a>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasRole('aluno')): ?>
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Portal do Estudante</p>
                            <ul class="app-menu-list">
                                <li>
                                    <a href="<?php echo e(route('painel')); ?>" class="app-menu-item <?php echo e(request()->routeIs('painel') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"/></svg>
                                        <span>Portal do Estudante</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.minhas-notas')); ?>" class="app-menu-item <?php echo e(request()->routeIs('portal.minhas-notas') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Notas de Frequência</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'exames')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/exames') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4"/></svg>
                                        <span>Exames</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.situacao-financeira')); ?>" class="app-menu-item <?php echo e(request()->routeIs('portal.situacao-financeira') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10v2m0 8v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Situação Financeira</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.mensalidades')); ?>" class="app-menu-item <?php echo e(request()->routeIs('portal.mensalidades') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Mensalidades</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'horarios')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/horarios') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Horários</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'material-academico')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/material-academico') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        <span>Material Académico</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.emolumentos')); ?>" class="app-menu-item <?php echo e(request()->routeIs('portal.emolumentos') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                        <span>Pagamento de Emolumentos</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.meus-dados')); ?>" class="app-menu-item <?php echo e(request()->routeIs('portal.meus-dados') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>Visualizar Dados do Estudante</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'plano-curricular')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/plano-curricular') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12h6m-6 4h6"/></svg>
                                        <span>Ver Plano Curricular</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'certificado')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/certificado') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                        <span>Certificado</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'pedidos')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/pedidos') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                        <span>Pedidos</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('portal.em-breve', 'avisos')); ?>" class="app-menu-item <?php echo e(request()->is('portal/em-breve/avisos') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        <span>Avisos</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->hasRole('administrador')): ?>
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Sistema e Segurança</p>
                            <ul class="app-menu-list">
                                <li>
                                    <a href="<?php echo e(route('acessos.utilizadores.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('acessos.utilizadores.*') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6m3-3h-6"/></svg>
                                        <span>Utilizadores</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('acessos.registos.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('acessos.registos.*') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                                        <span>Registos de acesso</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('acessos.auditoria.index')); ?>" class="app-menu-item <?php echo e(request()->routeIs('acessos.auditoria.*') ? 'is-active' : ''); ?>">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Auditoria</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </nav>

                <div class="app-sidebar-spacer"></div>
                <div class="app-sidebar-footer">
                    <p class="app-menu-group-label">Conta</p>
                    <ul class="app-menu-list">
                        <li>
                            <a href="<?php echo e(route('perfil.edit')); ?>" class="app-menu-item <?php echo e(request()->routeIs('perfil.*') ? 'is-active' : ''); ?>">
                                <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                <span>Meu perfil</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('acessos.meus')); ?>" class="app-menu-item <?php echo e(request()->routeIs('acessos.meus') ? 'is-active' : ''); ?>">
                                <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                                <span>Meus acessos</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('password.change')); ?>" class="app-menu-item <?php echo e(request()->routeIs('password.change') ? 'is-active' : ''); ?>">
                                <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 7.5 1 1M21 2l-9.6 9.6"/><circle cx="7.5" cy="16.5" r="5.5"/></svg>
                                <span>Alterar senha</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <div class="app-main">
            <main class="app-content">
                <div class="app-content-inner">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                        <div class="alert alert-success" role="status" style="margin-bottom:16px;">
                            <div><?php echo e(session('status')); ?></div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any() && ! request()->routeIs('login') && ! request()->routeIs('two-factor.*') && ! request()->routeIs('password.*')): ?>
                        <div class="alert alert-danger" role="alert" style="margin-bottom:16px;">
                            <div><?php echo e($errors->first()); ?></div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php echo e($slot); ?>

                </div>
            </main>
            <footer class="app-footer">
                <div class="app-footer-inner">
                    <span>&copy; <?php echo e(date('Y')); ?> <?php echo e(config('instituto.nome')); ?></span>
                    <span>Moçambique &middot; MZN &middot; Africa/Maputo</span>
                </div>
            </footer>
        </div>
    </div>
    <script>
        (function () {
            var toggle = document.getElementById('app-menu-toggle');
            var sidebar = document.getElementById('app-sidebar');
            var overlay = document.getElementById('app-overlay');

            if (! toggle || ! sidebar || ! overlay) {
                return;
            }

            function abrir() {
                sidebar.classList.add('is-open');
                overlay.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
            }

            function fechar() {
                sidebar.classList.remove('is-open');
                overlay.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function () {
                if (sidebar.classList.contains('is-open')) {
                    fechar();
                } else {
                    abrir();
                }
            });

            overlay.addEventListener('click', fechar);

            document.addEventListener('keydown', function (evento) {
                if (evento.key === 'Escape') {
                    fechar();
                }
            });

            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', fechar);
            });
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>