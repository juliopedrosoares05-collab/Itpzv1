@props(['title' => null])
@php
    $user = auth()->user();
    $homeUrl = route('painel');
    $nome = $user?->nome ?? 'Utilizador';
    $partes = preg_split('/\s+/', trim($nome)) ?: [];
    $iniciais = strtoupper(mb_substr($partes[0] ?? 'U', 0, 1) . mb_substr($partes[count($partes) - 1] ?? '', 0, 1));
    if (mb_strlen($iniciais) < 2) { $iniciais = strtoupper(mb_substr($nome, 0, 2)); }
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Painel' }} - {{ config('instituto.sigla', 'ITPZ') }}</title>
    <script>(function(){document.documentElement.setAttribute('data-tema','claro');})();</script>
    <link rel="stylesheet" href="{{ asset('css/app-tema.css') }}">
    @stack('styles')
</head>
<body data-perfil="{{ $user?->perfilActual() ?? '' }}">
    <header class="app-topbar">
        <div class="app-topbar-inner">
            <button type="button" class="app-menu-toggle" id="app-menu-toggle" aria-controls="app-sidebar" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Menu</span>
            </button>
            <a href="{{ $homeUrl }}" class="app-brand">
                @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                    <img src="{{ asset(config('instituto.logotipo')) }}" alt="Logótipo {{ config('instituto.sigla') }}" class="app-brand-logo" width="36" height="36">
                @else
                    <div class="app-brand-fallback" aria-hidden="true">{{ config('instituto.sigla', 'ITPZ') }}</div>
                @endif
                <div class="app-brand-text">
                    <span class="app-brand-name">{{ config('instituto.nome') }}</span>
                    <span class="app-brand-sub">Mocuba, Zambézia</span>
                </div>
            </a>

            <div class="app-user">
                <div class="app-avatar" aria-hidden="true">{{ $iniciais }}</div>
                <div class="app-user-meta">
                    <span class="app-user-name">{{ $nome }}</span>
                    <span class="app-user-role">{{ $user?->perfilLabel() }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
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
                                <a href="{{ route('painel') }}" class="app-menu-item {{ request()->routeIs('painel') ? 'is-active' : '' }}">
                                    <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75V21h13.5V9.75"/></svg>
                                    <span>Painel</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    @if ($user?->hasAnyRole(['administrador','secretaria','direcao','professor']))
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Académico</p>
                            <ul class="app-menu-list">
                                @if ($user?->hasAnyRole(['administrador','secretaria','direcao']))
                                    <li>
                                        <a href="{{ route('anos-lectivos.index') }}" class="app-menu-item {{ request()->routeIs('anos-lectivos.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                                            <span>Anos lectivos</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('cursos.index') }}" class="app-menu-item {{ request()->routeIs('cursos.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0118 20.5c-1.5-1-3.75-1.5-6-1.5s-4.5.5-6 1.5a12.083 12.083 0 01-.16-9.922L12 14z"/></svg>
                                            <span>Cursos</span>
                                        </a>
                                    </li>
                                @endif
                                @if ($user?->hasAnyRole(['administrador','secretaria']))
                                    <li>
                                        <a href="{{ route('disciplinas.index') }}" class="app-menu-item {{ request()->routeIs('disciplinas.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            <span>Disciplinas</span>
                                        </a>
                                    </li>
                                @endif
                                @if ($user?->hasAnyRole(['administrador','secretaria','direcao']))
                                    <li>
                                        <a href="{{ route('turmas.index') }}" class="app-menu-item {{ request()->routeIs('turmas.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a4 4 0 015-3.87M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Turmas</span>
                                        </a>
                                    </li>
                                @endif
                                @if ($user?->hasAnyRole(['administrador','secretaria']))
                                    <li>
                                        <a href="{{ route('pre-registos.index') }}" class="app-menu-item {{ request()->routeIs('pre-registos.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span>Pré-registos</span>
                                        </a>
                                    </li>
                                @endif
                                @if ($user?->hasAnyRole(['administrador','secretaria','direcao']))
                                    <li>
                                        <a href="{{ route('estudantes.index') }}" class="app-menu-item {{ request()->routeIs('estudantes.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                            <span>Estudantes</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('matriculas.index') }}" class="app-menu-item {{ request()->routeIs('matriculas.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                            <span>Matrículas</span>
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('avaliacoes.index') }}" class="app-menu-item {{ request()->routeIs('avaliacoes.*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Avaliações</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif

                    @if ($user?->hasAnyRole(['administrador','tesouraria','secretaria','direcao']))
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Financeiro</p>
                            <ul class="app-menu-list">
                                @if ($user?->hasAnyRole(['administrador','tesouraria']))
                                    <li>
                                        <a href="{{ route('financeiro.tipos-emolumento.index') }}" class="app-menu-item {{ request()->routeIs('financeiro.tipos-emolumento.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                                            <span>Tipos de emolumento</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('financeiro.tabelas-precos.index') }}" class="app-menu-item {{ request()->routeIs('financeiro.tabelas-precos.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            <span>Tabela de preços</span>
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('financeiro.cobrancas.index') }}" class="app-menu-item {{ request()->routeIs('financeiro.cobrancas.*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        <span>Cobranças</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('financeiro.recibos.index') }}" class="app-menu-item {{ request()->routeIs('financeiro.recibos.*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14h6m-6-4h6M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                                        <span>Recibos</span>
                                    </a>
                                </li>
                                @if ($user?->hasAnyRole(['administrador','tesouraria','direcao']))
                                    <li>
                                        <a href="{{ route('financeiro.relatorios.index') }}" class="app-menu-item {{ request()->routeIs('financeiro.relatorios.*') ? 'is-active' : '' }}">
                                            <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16V9m4 7v-4m4 4V7"/></svg>
                                            <span>Relatórios financeiros</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    @if ($user?->hasRole('aluno'))
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Minha área</p>
                            <ul class="app-menu-list">
                                <li>
                                    <a href="{{ route('portal.minhas-matriculas') }}" class="app-menu-item {{ request()->routeIs('portal.minhas-matriculas') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                                        <span>Minha matrícula</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('portal.minhas-notas') }}" class="app-menu-item {{ request()->routeIs('portal.minhas-notas') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Minhas notas</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('portal.minhas-cobrancas') }}" class="app-menu-item {{ request()->routeIs('portal.minhas-cobrancas*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                        <span>Minhas cobranças</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif

                    @if ($user?->hasRole('administrador'))
                        <div class="app-menu-group">
                            <p class="app-menu-group-label">Sistema e Segurança</p>
                            <ul class="app-menu-list">
                                <li>
                                    <a href="{{ route('acessos.utilizadores.index') }}" class="app-menu-item {{ request()->routeIs('acessos.utilizadores.*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6m3-3h-6"/></svg>
                                        <span>Utilizadores</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('acessos.registos.index') }}" class="app-menu-item {{ request()->routeIs('acessos.registos.*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                                        <span>Registos de acesso</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('acessos.auditoria.index') }}" class="app-menu-item {{ request()->routeIs('acessos.auditoria.*') ? 'is-active' : '' }}">
                                        <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Auditoria</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif
                </nav>

                <div class="app-sidebar-spacer"></div>
                <div class="app-sidebar-footer">
                    <p class="app-menu-group-label">Conta</p>
                    <ul class="app-menu-list">
                        <li>
                            <a href="{{ route('perfil.edit') }}" class="app-menu-item {{ request()->routeIs('perfil.*') ? 'is-active' : '' }}">
                                <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                <span>Meu perfil</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('acessos.meus') }}" class="app-menu-item {{ request()->routeIs('acessos.meus') ? 'is-active' : '' }}">
                                <svg class="app-menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                                <span>Meus acessos</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('password.change') }}" class="app-menu-item {{ request()->routeIs('password.change') ? 'is-active' : '' }}">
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
                    @if (session('status'))
                        <div class="alert alert-success" role="status" style="margin-bottom:16px;">
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif
                    @if ($errors->any() && ! request()->routeIs('login') && ! request()->routeIs('two-factor.*') && ! request()->routeIs('password.*'))
                        <div class="alert alert-danger" role="alert" style="margin-bottom:16px;">
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
            <footer class="app-footer">
                <div class="app-footer-inner">
                    <span>&copy; {{ date('Y') }} {{ config('instituto.nome') }}</span>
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
    @stack('scripts')
</body>
</html>
