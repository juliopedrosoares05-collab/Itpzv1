<x-layouts.guest title="Registo de Novo Estudante">
    <div class="reg-page">
        <div class="reg-page-watermark" aria-hidden="true">
            @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                <img src="{{ asset(config('instituto.logotipo')) }}" alt="">
            @endif
        </div>

        <header class="reg-header">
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
                    <p class="reg-subtitle">Preencha os seus dados em 2 passos. A Secretaria do ITPZ irá confirmar o seu registo.</p>
                </div>

                <div class="reg-card">
                    @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                        <div class="reg-card-watermark" aria-hidden="true">
                            <img src="{{ asset(config('instituto.logotipo')) }}" alt="">
                        </div>
                    @endif
                    <div class="reg-card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert" style="margin-bottom:18px;">
                                <div><strong>Erro:</strong> Verifique os campos indicados e tente novamente.</div>
                            </div>
                        @endif

                        <div id="passos-indicador">
                            <x-passos :passo="1" :total="2" :etapas="['Dados pessoais', 'Curso e acesso']" />
                        </div>
                        <div id="passos-indicador-2" style="display:none;">
                            <x-passos :passo="2" :total="2" :etapas="['Dados pessoais', 'Curso e acesso']" />
                        </div>

                        <form method="POST" action="{{ route('novo-estudante.store') }}" id="form-registo-estudante" novalidate>
                            @csrf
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
                                        <x-campo label="Nome completo" for="nome_completo" :obrigatorio="true" :erro="$errors->first('nome_completo')">
                                            <input class="campo-input {{ $errors->has('nome_completo') ? 'is-invalid' : '' }}" id="nome_completo" name="nome_completo" type="text" value="{{ old('nome_completo') }}" required autocomplete="name" placeholder="Ex.: Maria João Sitoe" aria-invalid="{{ $errors->has('nome_completo') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('nome_completo') ? 'nome_completo-erro' : '' }}">
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Data de nascimento" for="data_nascimento" :opcional="true" :erro="$errors->first('data_nascimento')">
                                            <input class="campo-input {{ $errors->has('data_nascimento') ? 'is-invalid' : '' }}" id="data_nascimento" name="data_nascimento" type="date" value="{{ old('data_nascimento') }}" autocomplete="bday" aria-invalid="{{ $errors->has('data_nascimento') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('data_nascimento') ? 'data_nascimento-erro' : '' }}">
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Sexo" for="sexo" :opcional="true" :erro="$errors->first('sexo')">
                                            <select class="campo-input campo-select {{ $errors->has('sexo') ? 'is-invalid' : '' }}" id="sexo" name="sexo" aria-invalid="{{ $errors->has('sexo') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('sexo') ? 'sexo-erro' : '' }}">
                                                <option value="">Seleccione</option>
                                                <option value="M" @selected(old('sexo')==='M')>Masculino</option>
                                                <option value="F" @selected(old('sexo')==='F')>Feminino</option>
                                            </select>
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Tipo de documento" for="tipo_documento" :opcional="true" :erro="$errors->first('tipo_documento')">
                                            <select class="campo-input campo-select {{ $errors->has('tipo_documento') ? 'is-invalid' : '' }}" id="tipo_documento" name="tipo_documento" aria-invalid="{{ $errors->has('tipo_documento') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('tipo_documento') ? 'tipo_documento-erro' : '' }}">
                                                <option value="">Seleccione</option>
                                                <option value="BI" @selected(old('tipo_documento')==='BI')>BI</option>
                                                <option value="DIRE" @selected(old('tipo_documento')==='DIRE')>DIRE</option>
                                                <option value="Carta de condução" @selected(old('tipo_documento')==='Carta de condução')>Carta de condução</option>
                                            </select>
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Número do documento" for="numero_documento" :opcional="true" :erro="$errors->first('numero_documento')">
                                            <input class="campo-input {{ $errors->has('numero_documento') ? 'is-invalid' : '' }}" id="numero_documento" name="numero_documento" type="text" value="{{ old('numero_documento') }}" placeholder="Ex.: 000000000A" aria-invalid="{{ $errors->has('numero_documento') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('numero_documento') ? 'numero_documento-erro' : '' }}">
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Telefone" for="telefone" :opcional="true" :erro="$errors->first('telefone')" ajuda="Ex.: 84 123 4567">
                                            <div class="campo-prefixo-wrap">
                                                <span class="campo-prefixo">+258</span>
                                                <input class="campo-input {{ $errors->has('telefone') ? 'is-invalid' : '' }}" id="telefone" name="telefone" type="tel" inputmode="numeric" value="{{ old('telefone') }}" autocomplete="tel" placeholder="84 123 4567" aria-invalid="{{ $errors->has('telefone') ? 'true' : 'false' }}" aria-describedby="telefone-ajuda{{ $errors->has('telefone') ? ' telefone-erro' : '' }}">
                                            </div>
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Email" for="email" :opcional="true" :erro="$errors->first('email')">
                                            <input class="campo-input {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="exemplo@email.com" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('email') ? 'email-erro' : '' }}">
                                        </x-campo>
                                    </div>

                                    <div class="reg-col-full">
                                        <x-campo label="Morada" for="morada" :opcional="true" :erro="$errors->first('morada')">
                                            <input class="campo-input {{ $errors->has('morada') ? 'is-invalid' : '' }}" id="morada" name="morada" type="text" value="{{ old('morada') }}" autocomplete="street-address" placeholder="Bairro, rua, localidade" aria-invalid="{{ $errors->has('morada') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('morada') ? 'morada-erro' : '' }}">
                                        </x-campo>
                                    </div>
                                </div>

                                <div class="reg-acoes">
                                    <div></div>
                                    <div class="reg-acoes-direita">
                                        <x-botao variante="principal" tipo="button" id="btn-proximo">Próximo <span aria-hidden="true">→</span></x-botao>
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
                                        <x-campo label="Curso" for="curso_id" :obrigatorio="true" :erro="$errors->first('curso_id')">
                                            <select class="campo-input campo-select {{ $errors->has('curso_id') ? 'is-invalid' : '' }}" id="curso_id" name="curso_id" required aria-invalid="{{ $errors->has('curso_id') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('curso_id') ? 'curso_id-erro' : '' }}">
                                                <option value="">Seleccione o curso</option>
                                                @foreach($cursos as $curso)
                                                    <option value="{{ $curso->id }}" @selected((string)old('curso_id')===(string)$curso->id)>{{ $curso->nome }} ({{ $curso->codigo }})</option>
                                                @endforeach
                                            </select>
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Regime" for="regime" :opcional="true" :erro="$errors->first('regime')">
                                            <select class="campo-input campo-select {{ $errors->has('regime') ? 'is-invalid' : '' }}" id="regime" name="regime" aria-invalid="{{ $errors->has('regime') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('regime') ? 'regime-erro' : '' }}">
                                                <option value="">Seleccione</option>
                                                @foreach(($regimes ?? collect()) as $regime)
                                                    <option value="{{ $regime }}" @selected(old('regime')===$regime)>{{ $regime }}</option>
                                                @endforeach
                                            </select>
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Centro" for="centro" :opcional="true" :erro="$errors->first('centro')">
                                            <select class="campo-input campo-select {{ $errors->has('centro') ? 'is-invalid' : '' }}" id="centro" name="centro" aria-invalid="{{ $errors->has('centro') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('centro') ? 'centro-erro' : '' }}">
                                                <option value="">Seleccione</option>
                                                @foreach(($centros ?? collect()) as $centro)
                                                    <option value="{{ $centro }}" @selected(old('centro', ($centros->first() ?? 'Mocuba'))===$centro)>{{ $centro }}</option>
                                                @endforeach
                                            </select>
                                        </x-campo>
                                    </div>

                                    <div class="reg-col-full">
                                        <x-campo label="Utilizador" for="utilizador_consulta" :obrigatorio="true" :erro="$errors->first('utilizador_consulta')" ajuda="Ex.: julio.sitoe (mínimo 4 caracteres). Vai usar este utilizador para consultar o seu pedido.">
                                            <input class="campo-input {{ $errors->has('utilizador_consulta') ? 'is-invalid' : '' }}" id="utilizador_consulta" name="utilizador_consulta" type="text" value="{{ old('utilizador_consulta') }}" required autocomplete="username" placeholder="Ex.: julio" aria-invalid="{{ $errors->has('utilizador_consulta') ? 'true' : 'false' }}" aria-describedby="utilizador_consulta-ajuda{{ $errors->has('utilizador_consulta') ? ' utilizador_consulta-erro' : '' }}">
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Palavra-passe" for="senha" :obrigatorio="true" :erro="$errors->first('senha')" ajuda="Mínimo 8 caracteres. Guarde esta palavra-passe.">
                                            <input class="campo-input {{ $errors->has('senha') ? 'is-invalid' : '' }}" id="senha" name="senha" type="password" required autocomplete="new-password" aria-invalid="{{ $errors->has('senha') ? 'true' : 'false' }}" aria-describedby="senha-ajuda{{ $errors->has('senha') ? ' senha-erro' : '' }}">
                                        </x-campo>
                                    </div>

                                    <div>
                                        <x-campo label="Confirmar palavra-passe" for="senha_confirmation" :obrigatorio="true" :erro="$errors->first('senha_confirmation')">
                                            <input class="campo-input {{ $errors->has('senha_confirmation') ? 'is-invalid' : '' }}" id="senha_confirmation" name="senha_confirmation" type="password" required autocomplete="new-password" aria-invalid="{{ $errors->has('senha_confirmation') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('senha_confirmation') ? 'senha_confirmation-erro' : '' }}">
                                        </x-campo>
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
                                        <x-botao variante="secundario" tipo="button" id="btn-voltar">Voltar</x-botao>
                                    </div>
                                    <div class="reg-acoes-direita">
                                        <x-botao variante="principal" tipo="submit" id="btn-enviar">Enviar registo</x-botao>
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

            var initialStep = {{ ($errors->has('curso_id') || $errors->has('regime') || $errors->has('centro') || $errors->has('utilizador_consulta') || $errors->has('senha') || $errors->has('senha_confirmation')) ? 2 : 1 }};
            showStep(initialStep);
        })();
    </script>
</x-layouts.guest>
