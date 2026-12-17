<x-layouts.guest title="Registo recebido">
    <div class="reg-page">
        <div class="reg-page-watermark" aria-hidden="true">
            @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                <img src="{{ asset(config('instituto.logotipo')) }}" alt="">
            @endif
        </div>

        <header class="reg-header reg-header-azul">
            <div class="reg-header-inner">
                <div class="reg-header-brand">
                    @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                        <img src="{{ asset(config('instituto.logotipo')) }}" alt="Logótipo {{ config('instituto.sigla') }}" class="reg-header-logo">
                    @endif
                    <div style="min-width:0;">
                        <p class="reg-header-name">Instituto Técnico Profissional da Zambézia</p>
                        <p class="reg-header-place">Mocuba, Zambézia</p>
                    </div>
                </div>
                <a href="{{ route('login') }}" class="reg-header-link">Voltar ao login</a>
            </div>
        </header>

        <main class="reg-main">
            <div class="reg-container">
                <div class="reg-intro">
                    <h1 class="reg-title">Registo de Novo Estudante</h1>
                    <p class="reg-subtitle">O seu pedido de pré-registo foi recebido.</p>
                </div>

                <div class="reg-card">
                    @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                        <div class="reg-card-watermark" aria-hidden="true">
                            <img src="{{ asset(config('instituto.logotipo')) }}" alt="">
                        </div>
                    @endif
                    <div class="reg-card-body">
                        <div class="alert alert-success" role="status" style="margin-bottom:18px;">
                            <div><strong>Pré-registo recebido.</strong></div>
                        </div>

                        <div style="border:1px solid var(--borda); border-radius:10px; background:var(--superficie-alt); padding:18px; margin-bottom:18px;">
                            <p style="margin:0 0 6px; font-size:13px; color:var(--texto-suave); font-weight:600; text-transform:uppercase; letter-spacing:0.04em;">Dados de acesso ao seu pedido</p>
                            @if(!empty($utilizador))
                                <p style="margin:0 0 8px; font-size:15px; color:var(--texto-suave);">Utilizador: <strong style="color:var(--texto); font-size:20px;">{{ $utilizador }}</strong></p>
                            @endif
                            <p style="margin:0; font-size:14px; color:var(--texto-suave);">Protocolo (referência): <strong style="color:var(--texto);">{{ $codigo }}</strong></p>
                            @if(!empty($nome))
                                <p style="margin:10px 0 0; font-size:14px; color:var(--texto-suave);">Nome: <strong style="color:var(--texto);">{{ $nome }}</strong></p>
                            @endif
                        </div>

                        <p style="margin:0 0 16px; font-size:15px; color:var(--texto); line-height:1.6;">
                            Registo recebido. Guarde o seu <strong>utilizador</strong> e a sua <strong>palavra-passe</strong> para consultar o estado do seu pedido. Dirija-se à Secretaria do ITPZ com os documentos e o comprovativo de pagamento da matrícula. Depois da confirmação, receberá o seu número de estudante e as credenciais definitivas de acesso.
                        </p>

     <div class="reg-acoes">
                            <a href="{{ route('login') }}" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; color:var(--texto); font-weight:600; text-decoration:none;">Ir para o login</a>
                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <a href="{{ route('novo-estudante.ficha') }}" target="_blank" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; color:var(--texto); font-weight:600; text-decoration:none;">Ver ficha</a>
                                <a href="{{ route('novo-estudante.ficha.descarregar') }}" class="btn-primary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1px solid var(--marca); border-radius:8px; background:var(--marca); color:var(--marca-texto); font-weight:700; text-decoration:none;">Descarregar PDF</a>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layouts.guest>
