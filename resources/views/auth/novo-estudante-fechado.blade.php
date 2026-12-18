<x-layouts.guest title="Inscrições encerradas">
    <div class="login-wrap">
        <div class="login-card-outer">
            <div class="login-stack">
                <div class="login-card">
                    <h1 class="login-title">Inscrições encerradas</h1>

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

                    @if ($errors->any())
                        <div class="login-alert login-alert-error" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <p style="margin:0 0 12px; font-size:14px; color:var(--texto); line-height:1.6; text-align:center;">
                        O período de pré-inscrição não está aberto de momento.
                    </p>

                    @if ($proximaJanela)
                        <div style="margin:0 0 16px; padding:14px; border:1px solid var(--borda); border-radius:8px; background:var(--superficie-alt); text-align:center;">
                            <p style="margin:0 0 4px; font-size:13px; color:var(--texto-suave);">Próxima abertura</p>
                            <p style="margin:0; font-size:14px; font-weight:600; color:var(--texto);">{{ $proximaJanela->nome }}</p>
                            <p style="margin:6px 0 0; font-size:13px; color:var(--texto-suave);">
                                {{ $proximaJanela->inicio_em?->format('d/m/Y H:i') }} — {{ $proximaJanela->fim_em?->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    @else
                        <p style="margin:0 0 16px; font-size:13px; color:var(--texto-suave); line-height:1.6; text-align:center;">
                            Aguarde a divulgação das datas pela instituição.
                        </p>
                    @endif

                    <p style="margin:0 0 16px; font-size:13px; color:var(--texto-suave); line-height:1.6; text-align:center;">
                        Se já fez a pré-inscrição, pode acompanhar o seu pedido.
                    </p>

                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <a href="{{ route('pre-registo.consulta') }}" class="login-link login-link-primary" style="text-decoration:none;">Acompanhar o meu pedido</a>
                        <a href="{{ route('login') }}" class="login-link login-link-secondary" style="text-decoration:none;">Ir para o login</a>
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
</x-layouts.guest>
