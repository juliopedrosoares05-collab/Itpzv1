<x-layouts.app title="Alterar Senha">
    @once
        @if (! (auth()->check() && auth()->user()->isAluno()))
            <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
            <style>
                .senha-fallback { max-width: 820px; margin: 0 auto; }
                .senha-fallback .portal-content-card { min-height: auto; }
            </style>
        @endif
    @endonce

    <div class="{{ auth()->check() && auth()->user()->isAluno() ? '' : 'senha-fallback' }}">
        <div class="{{ auth()->check() && auth()->user()->isAluno() ? '' : 'portal-content-card' }}">
            <div class="{{ auth()->check() && auth()->user()->isAluno() ? '' : 'portal-content-inner' }}">
                <h1 class="portal-page-title">Alterar Senha</h1>

                @if (auth()->user()?->mustChangePassword())
                    <div class="portal-alert portal-alert-info" role="alert">
                        Este é o seu primeiro acesso. Por segurança, deve definir uma nova senha antes de continuar.
                    </div>
                @endif

                <div class="portal-form-info">
                    A nova senha deve ter no mínimo <strong>8 caracteres</strong>, incluindo <strong>letras</strong> e <strong>números</strong>.
                </div>

                @if ($errors->any())
                    <div class="portal-alert portal-alert-error" role="alert">
                        <p style="margin:0;">Não foi possível alterar a senha. Verifique os campos abaixo.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="portal-form" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="portal-form-row">
                        <label for="current_password" class="portal-label">Senha actual</label>
                        <div class="portal-field">
                            <div class="portal-input-wrap">
                                <input
                                    id="current_password"
                                    name="current_password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    class="portal-input has-toggle"
                                    @error('current_password') aria-invalid="true" @enderror
                                >
                                <button type="button" class="portal-toggle-pass" data-toggle-password="current_password" aria-label="Mostrar senha" aria-pressed="false">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="portal-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="portal-form-row">
                        <label for="password" class="portal-label">Nova senha</label>
                        <div class="portal-field">
                            <div class="portal-input-wrap">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    class="portal-input has-toggle"
                                    @error('password') aria-invalid="true" @enderror
                                >
                                <button type="button" class="portal-toggle-pass" data-toggle-password="password" aria-label="Mostrar senha" aria-pressed="false">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="portal-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="portal-form-row">
                        <label for="password_confirmation" class="portal-label">Confirmar nova senha</label>
                        <div class="portal-field">
                            <div class="portal-input-wrap">
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    class="portal-input has-toggle"
                                >
                                <button type="button" class="portal-toggle-pass" data-toggle-password="password_confirmation" aria-label="Mostrar senha" aria-pressed="false">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="portal-form-actions">
                        <button type="submit" class="portal-btn portal-btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                if (btn.dataset.bound === '1') return;
                btn.dataset.bound = '1';
                btn.addEventListener('click', function () {
                    var id = btn.getAttribute('data-toggle-password');
                    var input = document.getElementById(id);
                    if (!input) return;
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
                });
            });
        })();
    </script>
</x-layouts.app>