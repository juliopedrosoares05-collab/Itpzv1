<x-layouts.guest title="Consultar pré-registo">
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
                    <h1 class="reg-title">Acesso do candidato</h1>
                    <p class="reg-subtitle">Entre com o seu utilizador e palavra-passe para ver ou actualizar os dados do seu pedido.</p>
                </div>

                <div class="reg-card">
                    @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                        <div class="reg-card-watermark" aria-hidden="true">
                            <img src="{{ asset(config('instituto.logotipo')) }}" alt="">
                        </div>
                    @endif
                    <div class="reg-card-body">
                        @if (!empty($erroConsulta))
                            <div class="alert alert-danger" role="alert" style="margin-bottom:18px;">
                                <div><strong>Erro:</strong> {{ $erroConsulta }}</div>
                            </div>
                        @endif

                        @if (empty($preRegisto))
                            <form method="POST" action="{{ route('pre-registo.consultar') }}" novalidate>
                                @csrf
                                <div class="reg-grid">
                                    <div class="reg-col-full">
                                        <x-campo label="Utilizador" for="utilizador_consulta" :obrigatorio="true" :erro="$errors->first('utilizador_consulta')" ajuda="Utilizador que definiu no registo.">
                                            <input class="campo-input {{ $errors->has('utilizador_consulta') ? 'is-invalid' : '' }}" id="utilizador_consulta" name="utilizador_consulta" type="text" value="{{ old('utilizador_consulta', $utilizador_consulta ?? '') }}" required autocomplete="username" placeholder="Ex.: julio" aria-describedby="utilizador_consulta-ajuda{{ $errors->has('utilizador_consulta') ? ' utilizador_consulta-erro' : '' }}">
                                        </x-campo>
                                    </div>
                                    <div class="reg-col-full">
                                        <x-campo label="Palavra-passe" for="senha" :obrigatorio="true" :erro="$errors->first('senha')">
                                            <input class="campo-input {{ $errors->has('senha') ? 'is-invalid' : '' }}" id="senha" name="senha" type="password" required autocomplete="current-password" aria-describedby="{{ $errors->has('senha') ? 'senha-erro' : '' }}">
                                        </x-campo>
                                    </div>
                                </div>
                                <div class="reg-acoes">
                                    <div>
                                        <a class="btn-secondary" href="{{ route('login') }}" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; color:var(--texto); font-weight:600; text-decoration:none;">Voltar ao login</a>
                                    </div>
                                    <div class="reg-acoes-direita">
                                        <x-botao variante="principal" tipo="submit">Consultar</x-botao>
                                    </div>
                                </div>
                            </form>
                        @else
                            @if (!empty($status))
                                <div class="alert alert-success" role="status" style="margin-bottom:18px;">
                                    <div>{{ $status }}</div>
                                </div>
                            @endif

                            <div class="alert alert-info" role="status" style="margin-bottom:18px;">
                                <div><strong>Estado:</strong> Inscrito por cadastrar</div>
                                <div style="margin-top:4px; font-size:13px;">Pode actualizar os seus dados enquanto o pedido aguarda confirmação da Secretaria.</div>
                            </div>
                                                        <div style="margin-bottom:20px; padding:16px; border:1px solid var(--borda); border-radius:10px; background:var(--superficie);">
                                <h2 style="margin:0 0 6px; font-size:16px; color:var(--texto);">Documentos de inscri??o</h2>
                                <p style="margin:0 0 14px; font-size:13px; color:var(--texto-suave); line-height:1.5;">Envie os documentos obrigat?rios (PDF, JPG ou PNG, m?x. 5 MB). A Secretaria ir? validar cada documento.</p>

                                @if($errors->has('tipo') || $errors->has('documento'))
                                    <div class="alert alert-danger" role="alert" style="margin-bottom:12px;">
                                        {{ $errors->first('tipo') ?: $errors->first('documento') }}
                                    </div>
                                @endif

                                <div style="display:grid; gap:10px;">
                                    @foreach(($checklistDocumentos ?? $preRegisto->checklistDocumentos()) as $item)
                                        @php $doc = $item['documento']; @endphp
                                        <div style="padding:12px; border:1px solid var(--borda); border-radius:8px; background:var(--superficie-alt);">
                                            <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start; flex-wrap:wrap;">
                                                <div style="min-width:220px;">
                                                    <div style="font-size:14px; font-weight:600; color:var(--texto);">{{ $item['label'] }}</div>
                                                    <div style="margin-top:4px; font-size:12px; color:var(--texto-suave);">
                                                        @if(! $doc)
                                                            <span>N?o enviado</span>
                                                        @else
                                                            <a href="{{ route('pre-registo.documentos.download', $doc) }}" style="color:var(--marca);">{{ $doc->nome_original }}</a>
                                                            <span> ? {{ $doc->created_at?->format('d/m/Y H:i') }}</span>
                                                        @endif
                                                    </div>
                                                    @if($doc?->observacao)
                                                        <div style="margin-top:4px; font-size:12px; color:var(--texto-suave);">Observa??o: {{ $doc->observacao }}</div>
                                                    @endif
                                                </div>
                                                <div>
                                                    @if(! $doc)
                                                        <span class="badge" style="background:var(--superficie); color:var(--texto-suave); border:1px solid var(--borda);">Em falta</span>
                                                    @elseif($doc->estado === 'aprovado')
                                                        <span class="badge badge-success">Aprovado</span>
                                                    @elseif($doc->estado === 'rejeitado')
                                                        <span class="badge badge-danger">Rejeitado</span>
                                                    @else
                                                        <span class="badge badge-warning">Pendente</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <form method="POST" action="{{ route('pre-registo.documentos.upload') }}" enctype="multipart/form-data" style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap; align-items:flex-end;">
                                                @csrf
                                                <input type="hidden" name="tipo" value="{{ $item['tipo'] }}">
                                                <div style="flex:1; min-width:220px;">
                                                    <label class="form-label" for="doc_{{ $item['tipo'] }}" style="font-size:12px;">{{ $doc ? 'Substituir ficheiro' : 'Carregar ficheiro' }}</label>
                                                    <input class="form-input" id="doc_{{ $item['tipo'] }}" name="documento" type="file" accept=".pdf,.jpg,.jpeg,.png">
                                                </div>
                                                <button type="submit" class="btn btn-secondary">{{ $doc ? 'Substituir' : 'Enviar' }}</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
<div style="margin-bottom:16px; padding:12px 14px; border:1px solid var(--borda); border-radius:10px; background:var(--superficie-alt); font-size:14px; color:var(--texto-suave);">
                                Utilizador: <strong style="color:var(--texto);">{{ $preRegisto->utilizador_consulta }}</strong>
                                <span style="margin:0 8px;">|</span>
                                Protocolo: <strong style="color:var(--texto);">{{ $preRegisto->codigo_protocolo }}</strong>
                            </div>

                            <form method="POST" action="{{ route('pre-registo.actualizar') }}" novalidate>
                                @csrf
                                <input type="hidden" name="codigo_protocolo" value="{{ $preRegisto->codigo_protocolo }}">

                                <div class="reg-step-title-wrap">
                                    <h2 class="reg-step-title">Dados pessoais</h2>
                                    <p class="reg-step-desc">Os seus dados de identificação.</p>
                                </div>

                                <div class="reg-grid">
                                    <div class="reg-col-full">
                                        <x-campo label="Nome completo" for="nome_completo" :obrigatorio="true" :erro="$errors->first('nome_completo')">
                                            <input class="campo-input {{ $errors->has('nome_completo') ? 'is-invalid' : '' }}" id="nome_completo" name="nome_completo" type="text" value="{{ old('nome_completo', $preRegisto->nome_completo) }}" required autocomplete="name">
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Data de nascimento" for="data_nascimento" :opcional="true" :erro="$errors->first('data_nascimento')">
                                            <input class="campo-input {{ $errors->has('data_nascimento') ? 'is-invalid' : '' }}" id="data_nascimento" name="data_nascimento" type="date" value="{{ old('data_nascimento', optional($preRegisto->data_nascimento)->format('Y-m-d')) }}" autocomplete="bday">
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Sexo" for="sexo" :opcional="true" :erro="$errors->first('sexo')">
                                            <select class="campo-input campo-select {{ $errors->has('sexo') ? 'is-invalid' : '' }}" id="sexo" name="sexo">
                                                <option value="">Seleccione</option>
                                                <option value="M" @selected(old('sexo', $preRegisto->sexo)==='M')>Masculino</option>
                                                <option value="F" @selected(old('sexo', $preRegisto->sexo)==='F')>Feminino</option>
                                            </select>
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Tipo de documento" for="tipo_documento" :opcional="true" :erro="$errors->first('tipo_documento')">
                                            <select class="campo-input campo-select {{ $errors->has('tipo_documento') ? 'is-invalid' : '' }}" id="tipo_documento" name="tipo_documento">
                                                <option value="">Seleccione</option>
                                                <option value="BI" @selected(old('tipo_documento', $preRegisto->tipo_documento)==='BI')>BI</option>
                                                <option value="DIRE" @selected(old('tipo_documento', $preRegisto->tipo_documento)==='DIRE')>DIRE</option>
                                                <option value="Carta de condução" @selected(old('tipo_documento', $preRegisto->tipo_documento)==='Carta de condução')>Carta de condução</option>
                                            </select>
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Número do documento" for="numero_documento" :opcional="true" :erro="$errors->first('numero_documento')">
                                            <input class="campo-input {{ $errors->has('numero_documento') ? 'is-invalid' : '' }}" id="numero_documento" name="numero_documento" type="text" value="{{ old('numero_documento', $preRegisto->numero_documento) }}">
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Telefone" for="telefone" :opcional="true" :erro="$errors->first('telefone')" ajuda="Ex.: 84 123 4567">
                                            <div class="campo-prefixo-wrap">
                                                <span class="campo-prefixo">+258</span>
                                                <input class="campo-input {{ $errors->has('telefone') ? 'is-invalid' : '' }}" id="telefone" name="telefone" type="tel" inputmode="numeric" value="{{ old('telefone', $preRegisto->telefone) }}" autocomplete="tel" placeholder="84 123 4567">
                                            </div>
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Email" for="email" :opcional="true" :erro="$errors->first('email')">
                                            <input class="campo-input {{ $errors->has('email') ? 'is-invalid' : '' }}" id="email" name="email" type="email" value="{{ old('email', $preRegisto->email) }}" autocomplete="email">
                                        </x-campo>
                                    </div>
                                    <div class="reg-col-full">
                                        <x-campo label="Morada" for="morada" :opcional="true" :erro="$errors->first('morada')">
                                            <input class="campo-input {{ $errors->has('morada') ? 'is-invalid' : '' }}" id="morada" name="morada" type="text" value="{{ old('morada', $preRegisto->morada) }}" autocomplete="street-address">
                                        </x-campo>
                                    </div>
                                </div>

                                <div class="reg-step-title-wrap" style="margin-top:24px;">
                                    <h2 class="reg-step-title">Curso e acesso</h2>
                                    <p class="reg-step-desc">Pode actualizar o curso e os dados de acesso.</p>
                                </div>

                                <div class="reg-grid">
                                    <div class="reg-col-full">
                                        <x-campo label="Curso" for="curso_id" :obrigatorio="true" :erro="$errors->first('curso_id')">
                                            <select class="campo-input campo-select {{ $errors->has('curso_id') ? 'is-invalid' : '' }}" id="curso_id" name="curso_id" required>
                                                <option value="">Seleccione o curso</option>
                                                @foreach(($cursos ?? collect()) as $curso)
                                                    <option value="{{ $curso->id }}" @selected((string)old('curso_id', $preRegisto->curso_id)===(string)$curso->id)>{{ $curso->nome }} ({{ $curso->codigo }})</option>
                                                @endforeach
                                            </select>
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Regime" for="regime" :opcional="true" :erro="$errors->first('regime')">
                                            <select class="campo-input campo-select {{ $errors->has('regime') ? 'is-invalid' : '' }}" id="regime" name="regime">
                                                <option value="">Seleccione</option>
                                                @foreach(($regimes ?? collect()) as $regime)
                                                    <option value="{{ $regime }}" @selected(old('regime', $preRegisto->regime)===$regime)>{{ $regime }}</option>
                                                @endforeach
                                            </select>
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Centro" for="centro" :opcional="true" :erro="$errors->first('centro')">
                                            <select class="campo-input campo-select {{ $errors->has('centro') ? 'is-invalid' : '' }}" id="centro" name="centro">
                                                <option value="">Seleccione</option>
                                                @foreach(($centros ?? collect()) as $centro)
                                                    <option value="{{ $centro }}" @selected(old('centro', $preRegisto->centro)===$centro)>{{ $centro }}</option>
                                                @endforeach
                                            </select>
                                        </x-campo>
                                    </div>
                                    <div class="reg-col-full">
                                        <x-campo label="Utilizador" for="utilizador_consulta" :obrigatorio="true" :erro="$errors->first('utilizador_consulta')" ajuda="Pode alterar o utilizador, se necessário.">
                                            <input class="campo-input {{ $errors->has('utilizador_consulta') ? 'is-invalid' : '' }}" id="utilizador_consulta" name="utilizador_consulta" type="text" value="{{ old('utilizador_consulta', $preRegisto->utilizador_consulta) }}" required autocomplete="username">
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Nova palavra-passe" for="senha" :opcional="true" :erro="$errors->first('senha')" ajuda="Deixe em branco para manter a palavra-passe actual.">
                                            <input class="campo-input {{ $errors->has('senha') ? 'is-invalid' : '' }}" id="senha" name="senha" type="password" autocomplete="new-password">
                                        </x-campo>
                                    </div>
                                    <div>
                                        <x-campo label="Confirmar nova palavra-passe" for="senha_confirmation" :opcional="true" :erro="$errors->first('senha_confirmation')">
                                            <input class="campo-input {{ $errors->has('senha_confirmation') ? 'is-invalid' : '' }}" id="senha_confirmation" name="senha_confirmation" type="password" autocomplete="new-password">
                                        </x-campo>
                                    </div>
                                </div>

                                <div class="reg-acoes">
                                    <div>
                                        <button type="submit" form="form-sair-consulta" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; background:transparent; color:var(--texto); font-weight:600; cursor:pointer;">Sair</button>
                                    </div>
                                    <div class="reg-acoes-direita" style="flex-wrap:wrap;">
                                        <button type="submit" form="form-ficha" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; background:transparent; color:var(--texto); font-weight:600; cursor:pointer;">Ver ficha</button>
                                        <a href="{{ route('pre-registo.ficha.descarregar') }}" class="btn-secondary" style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1.5px solid var(--borda); border-radius:8px; background:transparent; color:var(--texto); font-weight:600; text-decoration:none;">Descarregar PDF</a>
                                        <x-botao variante="principal" tipo="submit">Guardar alterações</x-botao>
                                    </div>
                                </div>
                            </form>

                            <form method="POST" action="{{ route('pre-registo.ficha') }}" target="_blank" id="form-ficha" style="display:none;">
                                @csrf
                                <input type="hidden" name="codigo_protocolo" value="{{ $preRegisto->codigo_protocolo }}">
                            </form>
                            <form method="POST" action="{{ route('pre-registo.sair') }}" id="form-sair-consulta" style="display:none;">
                                @csrf
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layouts.guest>
