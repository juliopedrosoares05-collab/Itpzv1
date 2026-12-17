<x-layouts.guest title="Entrar">
    <div class="login-wrap">
        <div class="login-card-outer">
            <div class="login-stack">
                <div class="login-card">
                    <h1 class="login-title">Sistema de Gestão do {{ config('instituto.sigla', 'ITPZ') }}</h1>

                    <div class="login-logo-wrap">
                        @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                            <img
                                src="{{ asset(config('instituto.logotipo')) }}"
                                alt="Logótipo do {{ config('instituto.nome') }}"
                                class="login-logo"
                                width="110"
                                height="110"
                            >
                        @else
                            <div class="login-logo-fallback" aria-label="{{ config('instituto.sigla', 'ITPZ') }}">
                                {{ config('instituto.sigla', 'ITPZ') }}
                            </div>
                        @endif
                    </div>

                    @if (session('status'))
                        <div class="login-alert login-alert-success" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="login-alert login-alert-error" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="login-form" id="login-form" novalidate>
                        @csrf

                        <div class="login-field">
                            <label for="utilizador" class="sr-only">Usuário</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                <input
                                    id="utilizador"
                                    name="utilizador"
                                    type="text"
                                    class="login-input"
                                    value="{{ old('utilizador') }}"
                                    placeholder="Usuário"
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    required
                                    autofocus
                                    aria-label="Usuário"
                                    title="Número de estudante ou de funcionário (com ou sem pontos)"
                                >
                            </div>
                            <p class="login-help">Para contas já confirmadas: número de estudante ou de funcionário (com ou sem pontos).</p>
                        </div>

                        <div class="login-field">
                            <label for="password" class="sr-only">Senha</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="login-input"
                                    placeholder="Senha"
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

                    <div style="margin-top:18px; padding:14px 14px 12px; border:1px solid var(--borda); border-radius:10px; background:var(--superficie-alt);">
                        <p style="margin:0 0 10px; font-size:13px; font-weight:700; color:var(--texto);">É candidato novo?</p>
                        <p style="margin:0 0 12px; font-size:13px; color:var(--texto-suave); line-height:1.5;">Faça o pré-registo ou acompanhe o seu pedido. O acesso do candidato usa o utilizador e a palavra-passe criados no pré-registo (não serve para este login).</p>
                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                            <a href="{{ route('novo-estudante') }}" class="login-link login-link-primary" style="text-decoration:none;">Fazer pré-registo</a>
                            <a href="{{ route('pre-registo.consulta') }}" class="login-link login-link-secondary" style="text-decoration:none;">Acompanhar o meu pedido</a>
                        </div>
                    </div>

                    <hr class="login-divider">

                    <div class="login-footer">
                        <p class="login-footer-main">{{ now()->year }} | {{ config('instituto.sigla', 'ITPZ') }}</p>
                        <p class="login-footer-sub">&copy; Sistema de Gestão do {{ config('instituto.sigla', 'ITPZ') }}</p>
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
</x-layouts.guest>