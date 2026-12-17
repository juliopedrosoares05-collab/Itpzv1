@props(['title' => null])

@php
    $user = auth()->user();
    $nomeInstituto = config('instituto.nome');
    $sigla = config('instituto.sigla', 'ITPZ');
    $logotipo = config('instituto.logotipo');
    $logotipoExiste = $logotipo && file_exists(public_path($logotipo));

    $itens = [
        ['label' => 'Início', 'route' => 'portal.inicio', 'active' => request()->routeIs('portal.inicio'), 'icon' => 'home'],
        ['label' => 'Notas', 'route' => 'portal.notas', 'active' => request()->routeIs('portal.notas'), 'icon' => 'notas'],
        ['label' => 'Situação Financeira', 'route' => 'portal.situacao-financeira', 'active' => request()->routeIs('portal.situacao-financeira'), 'icon' => 'financeiro'],
        ['label' => 'Pagamentos', 'route' => 'portal.pagamentos', 'active' => request()->routeIs('portal.pagamentos'), 'icon' => 'pagamentos'],
    ];

    $grupos = [
        [
            'titulo' => 'Portal do Estudante',
            'aberto' => request()->routeIs('portal.inicio', 'portal.notas', 'portal.situacao-financeira', 'portal.pagamentos', 'portal.matricula', 'portal.horarios', 'portal.material', 'portal.atividades', 'portal.plano-curricular', 'portal.dados-estudante', 'portal.certificado', 'portal.pedidos', 'portal.avisos'),
            'itens' => [
                ['label' => 'Notas de Frequência', 'route' => 'portal.notas', 'active' => request()->routeIs('portal.notas')],
                ['label' => 'Situação Financeira', 'route' => 'portal.situacao-financeira', 'active' => request()->routeIs('portal.situacao-financeira')],
                ['label' => 'Situação de Matrícula', 'route' => 'portal.matricula', 'active' => request()->routeIs('portal.matricula')],
                ['label' => 'Horários', 'route' => 'portal.horarios', 'active' => request()->routeIs('portal.horarios')],
                ['label' => 'Material Académico', 'route' => 'portal.material', 'active' => request()->routeIs('portal.material')],
                ['label' => 'Atividades', 'route' => 'portal.atividades', 'active' => request()->routeIs('portal.atividades')],
                ['label' => 'Plano Curricular', 'route' => 'portal.plano-curricular', 'active' => request()->routeIs('portal.plano-curricular')],
                ['label' => 'Dados do Estudante', 'route' => 'portal.dados-estudante', 'active' => request()->routeIs('portal.dados-estudante')],
                ['label' => 'Certificado', 'route' => 'portal.certificado', 'active' => request()->routeIs('portal.certificado')],
                ['label' => 'Pedidos', 'route' => 'portal.pedidos', 'active' => request()->routeIs('portal.pedidos')],
                ['label' => 'Avisos', 'route' => 'portal.avisos', 'active' => request()->routeIs('portal.avisos')],
            ],
        ],
        [
            'titulo' => 'Personalizações',
            'aberto' => request()->routeIs('portal.dados-pessoais', 'password.change', 'acessos.meus'),
            'itens' => [
                ['label' => 'Dados Pessoais', 'route' => 'portal.dados-pessoais', 'active' => request()->routeIs('portal.dados-pessoais')],
                ['label' => 'Alterar Senha', 'route' => 'password.change', 'active' => request()->routeIs('password.change')],
                ['label' => 'Histórico de sessões', 'route' => 'acessos.meus', 'active' => request()->routeIs('acessos.meus')],
            ],
        ],
    ];

    $mostrarAviso = (bool) config('instituto.aviso_portal');
    $avisoTexto = (string) config('instituto.aviso_portal');
    $avisoLink = config('instituto.aviso_portal_link');
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Portal do Estudante' }} - {{ $sigla }}</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    @livewireStyles
</head>
<body class="portal-page">
    <header class="portal-topbar">
        <div class="portal-topbar-inner">
            <a href="{{ route('portal.inicio') }}" class="portal-brand" wire:navigate>
                @if ($logotipoExiste)
                    <img src="{{ asset($logotipo) }}" alt="{{ $sigla }}" class="portal-brand-logo" width="36" height="36">
                @endif
                <span class="portal-brand-text">
                    <span class="portal-brand-name">{{ $nomeInstituto }}</span>
                    <span class="portal-brand-sub">Mocuba, Zambézia</span>
                </span>
            </a>

            <nav class="portal-nav portal-nav-desktop" aria-label="Navegação principal">
                @foreach ($itens as $item)
                    <a href="{{ route($item['route']) }}" wire:navigate class="portal-nav-item {{ $item['active'] ? 'is-active' : '' }}">
                        @if ($item['icon'] === 'home')
                            <svg class="portal-nav-icon" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                        @elseif ($item['icon'] === 'notas')
                            <svg class="portal-nav-icon" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/></svg>
                        @elseif ($item['icon'] === 'financeiro')
                            <svg class="portal-nav-icon" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                        @else
                            <svg class="portal-nav-icon" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="portal-user-area portal-user-area-desktop">
                <div class="portal-user-name-wrap">
                    <span class="portal-user-label">Nome do Utilizador:</span>
                    <span class="portal-user-name">{{ $user?->nome }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="portal-logout-form">
                    @csrf
                    <button type="submit" class="portal-logout-btn">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h5a1 1 0 100-2H4V5h4a1 1 0 100-2H3zm11.707 4.293a1 1 0 00-1.414 1.414L14.586 10l-1.293 1.293a1 1 0 101.414 1.414l2-2a1 1 0 000-1.414l-2-2z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M7 10a1 1 0 011-1h7.586l-1.293-1.293a1 1 0 111.414-1.414l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L15.586 11H8a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                        <span>SAIR</span>
                    </button>
                </form>
            </div>

            <button type="button" class="portal-menu-toggle" id="portal-menu-toggle" aria-controls="portal-sidebar" aria-expanded="false">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Menu</span>
            </button>
        </div>
    </header>

    <div class="portal-overlay" id="portal-overlay"></div>

    <div class="portal-main">
        <aside class="portal-sidebar" id="portal-sidebar" aria-label="Menu do sistema">
            <div class="portal-sidebar-card portal-stack-card">
                <h2 class="portal-menu-title">Menu do Sistema</h2><!-- hist -->
                <div class="portal-user-name-wrap portal-user-name-wrap-mobile">
                    <span class="portal-user-label">Nome do Utilizador:</span>
                    <span class="portal-user-name">{{ $user?->nome }}</span>
                </div>

                @foreach ($grupos as $i => $grupo)
                    @php
                        $treeId = $i === 0 ? 'tree-portal' : 'tree-grupo-' . $i;
                        $aberto = false;
                    @endphp
                    <div class="portal-tree-group" data-tree-group>
                        <button type="button" class="portal-tree-btn" data-tree-toggle="{{ $treeId }}" aria-expanded="{{ $aberto ? 'true' : 'false' }}">
                            <span class="portal-tree-marker"></span>
                            <span class="portal-tree-label">{{ $grupo['titulo'] }}</span>
                            <svg class="portal-tree-arrow {{ $aberto ? 'is-open' : '' }}" width="14" height="14" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>
                        <ul id="{{ $treeId }}" class="portal-subitems{{ $aberto ? ' is-open' : '' }}" @if(! $aberto) hidden @endif>
                            @foreach ($grupo['itens'] as $sub)
                                <li>
                                    <a href="{{ route($sub['route']) }}" wire:navigate class="portal-subitem {{ $sub['active'] ? 'is-active' : '' }}">
                                        {{ $sub['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <form method="POST" action="{{ route('logout') }}" class="portal-logout-form" style="margin-top:10px;">
                    @csrf
                    <button type="submit" class="portal-logout-btn" style="width:100%;justify-content:center;">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h5a1 1 0 100-2H4V5h4a1 1 0 100-2H3zm11.707 4.293a1 1 0 00-1.414 1.414L14.586 10l-1.293 1.293a1 1 0 101.414 1.414l2-2a1 1 0 000-1.414l-2-2z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M7 10a1 1 0 011-1h7.586l-1.293-1.293a1 1 0 111.414-1.414l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L15.586 11H8a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                        <span>SAIR</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="portal-content-col">
            @if (session('status'))
                <div class="portal-alert portal-alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any() && ! request()->routeIs('password.*') && ! request()->routeIs('login'))
                <div class="portal-alert portal-alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <main class="portal-content-card" id="portal-content">
                <div class="portal-content-inner">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <div id="portal-loading" class="portal-loading" aria-hidden="true">
        <div class="portal-loading-card" role="status" aria-live="polite">
            <div class="portal-loading-spinner" aria-hidden="true"></div>
            <div class="portal-loading-title">Aguarde...</div>
            <div class="portal-loading-text">A processar o seu pedido.</div>
        </div>
    </div>

    @if ($mostrarAviso && ! session('toast_aviso_dispensado'))
        <div class="portal-toast" data-toast="aviso">
            <button type="button" class="portal-toast-close" data-dismiss-toast="aviso" aria-label="Fechar aviso">&times;</button>
            <div class="portal-toast-icon portal-toast-icon-blue" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 3"/></svg>
            </div>
            <div>
                <p class="portal-toast-title portal-toast-title-blue">Aviso!</p>
                <p class="portal-toast-text">
                    @if ($avisoLink)
                        <a href="{{ $avisoLink }}" class="portal-toast-link">{{ $avisoTexto }}</a>
                    @else
                        {{ $avisoTexto }}
                    @endif
                </p>
            </div>
        </div>
    @endif

    @if (session()->has('impersonador_id') && ! session('toast_suporte_dispensado'))
        <div class="portal-toast portal-toast-bottom" data-toast="suporte">
            <button type="button" class="portal-toast-close" data-dismiss-toast="suporte" aria-label="Fechar aviso">&times;</button>
            <div class="portal-toast-icon portal-toast-icon-red" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
            </div>
            <div>
                <p class="portal-toast-title portal-toast-title-red">ATENÇÃO!</p>
                <p class="portal-toast-text">Está em modo de suporte técnico. <a href="{{ route('suporte.impersonar.terminar') }}" class="portal-toast-link-red">Voltar ao administrador</a>.</p>
            </div>
        </div>
    @endif

    @if (session('status') && ! session('toast_login_dispensado'))
        <div class="portal-toast portal-toast-bottom-right" data-toast="login">
            <button type="button" class="portal-toast-close" data-dismiss-toast="login" aria-label="Fechar mensagem">&times;</button>
            <div class="portal-toast-icon portal-toast-icon-green" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
            <div>
                <p class="portal-toast-title portal-toast-title-green">Sucesso!</p>
                <p class="portal-toast-text">Logado no sistema com sucesso.</p>
            </div>
        </div>
    @endif

    @if (is_null($user?->termos_aceites_em) && ! session('toast_termos_dispensado'))
        <div class="portal-toast" data-toast="termos" style="top: 86px; right: 290px;">
            <button type="button" class="portal-toast-close" data-dismiss-toast="termos" aria-label="Fechar aviso">&times;</button>
            <div class="portal-toast-icon portal-toast-icon-red" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
            </div>
            <div>
                <p class="portal-toast-title portal-toast-title-red">ATENÇÃO!</p>
                <p class="portal-toast-text">
                    <button type="button" class="portal-toast-link-red portal-toast-action" id="abrir-termos-toast">Termos de uso não aceites. Clique para aceitar</button>
                </p>
            </div>
        </div>
    @endif

    <dialog class="portal-modal" id="modal-termos" aria-labelledby="modal-termos-titulo">
        <div class="portal-modal-card">
            <div class="portal-modal-header">
                <h2 id="modal-termos-titulo" class="portal-modal-title">Termos de Uso</h2>
            </div>
            <div class="portal-modal-body">
                <p>O ITPZ pretende manter os dados do utilizador seguros e em privado. A informação de contacto será utilizada para informar a comunidade do ITPZ através de publicações de avisos, comunicados de imprensa, actualizações sobre eventos e informações relacionadas com a nossa instituição.</p>
                <p>O ITPZ não utilizará os seus dados para outros fins que não sejam os mencionados ou exigidos por lei.</p>
                <p>Os nossos sistemas usam tecnologias para garantir o máximo de segurança dos seus dados e mantê-los em sigilo. Quaisquer alterações aos nossos termos de uso serão comunicadas neste portal.</p>
            </div>
            <div class="portal-modal-footer">
                <form method="POST" action="{{ route('portal.termos.aceitar') }}">
                    @csrf
                    <button type="submit" class="portal-btn portal-btn-primary">Aceitar os termos de uso</button>
                </form>
                <button type="button" class="portal-btn portal-btn-default" data-close-modal="modal-termos">Aceitar depois</button>
            </div>
        </div>
    </dialog>

    <script>
        (function () {
            var toggle = document.getElementById('portal-menu-toggle');
            var sidebar = document.getElementById('portal-sidebar');
            var overlay = document.getElementById('portal-overlay');

            function setMenu(open) {
                if (!sidebar) return;
                sidebar.classList.toggle('is-open', open);
                if (overlay) overlay.classList.toggle('is-open', open);
                if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            if (toggle) toggle.addEventListener('click', function () { setMenu(!sidebar.classList.contains('is-open')); });
            if (overlay) overlay.addEventListener('click', function () { setMenu(false); });

            document.querySelectorAll('[data-tree-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var group = btn.closest('[data-tree-group]');
                    if (!group) return;
                    var list = group.querySelector('.portal-subitems') || group.querySelector('.portal-submenu');
                    var arrow = group.querySelector('.portal-tree-arrow');
                    var open = list.classList.toggle('is-open');
                    if (list) {
                        if (open) { list.removeAttribute('hidden'); } else { list.setAttribute('hidden', ''); }
                    }
                    if (arrow) arrow.classList.toggle('is-open', open);
                    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            });

            function abrirModal(id) {
                var d = document.getElementById(id);
                if (d && typeof d.showModal === 'function') d.showModal();
            }
            function fecharModal(id) {
                var d = document.getElementById(id);
                if (d && d.open) d.close();
            }

            var abrirTermos = document.getElementById('abrir-termos-toast');
            if (abrirTermos) abrirTermos.addEventListener('click', function () { abrirModal('modal-termos'); });

            document.querySelectorAll('[data-close-modal]').forEach(function (el) {
                el.addEventListener('click', function () { fecharModal(el.getAttribute('data-close-modal')); });
            });
            ['modal-termos'].forEach(function (id) {
                var d = document.getElementById(id);
                if (!d) return;
                d.addEventListener('click', function (e) {
                    var rect = d.getBoundingClientRect();
                    var inside = rect.top <= e.clientY && e.clientY <= rect.bottom && rect.left <= e.clientX && e.clientX <= rect.right;
                    if (!inside) d.close();
                });
            });

            var csrf = document.querySelector('meta[name="csrf-token"]');
            var csrfToken = csrf ? csrf.getAttribute('content') : '';
            document.querySelectorAll('[data-dismiss-toast]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var name = btn.getAttribute('data-dismiss-toast');
                    var toast = btn.closest('.portal-toast');
                    if (toast) toast.style.display = 'none';
                    if (!name) return;
                    fetch('{{ route('portal.toasts.dispensar') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ toast: name })
                    }).catch(function () {});
                });
            });

            var loading = document.getElementById('portal-loading');
            function showLoading() { if (loading) { loading.classList.add('is-visible'); loading.setAttribute('aria-hidden', 'false'); } }
            function hideLoading() { if (loading) { loading.classList.remove('is-visible'); loading.setAttribute('aria-hidden', 'true'); } }

            document.addEventListener('livewire:navigate', showLoading);
            document.addEventListener('livewire:navigated', hideLoading);
            window.addEventListener('pageshow', hideLoading);

            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (form && form.closest && form.closest('.portal-modal')) return;
                if (form && form.method && form.method.toLowerCase() === 'post') {
                    showLoading();
                }
            });
        })();
    </script>

    @livewireScripts
</body>
</html>