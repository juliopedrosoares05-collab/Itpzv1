<x-layouts.app title="Pré-registo {{ $preRegisto->codigo_protocolo }}">
    <x-pagina-titulo titulo="Pré-registo" subtitulo="Detalhe do pedido de inscrição." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('pre-registos.index') }}" class="btn btn-secondary">← Voltar à lista</a>
    </div>

    @if(session('status'))
        <div class="alert alert-success" role="status" style="margin-bottom:16px;">{{ session('status') }}</div>
    @endif
    @if(session('erro'))
        <div class="alert alert-danger" role="alert" style="margin-bottom:16px;">{{ session('erro') }}</div>
    @endif

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:16px;">
                <div>
                    <p style="margin:0 0 4px; color:var(--texto-suave); font-size:13px;">Protocolo</p>
                    <p style="margin:0; font-size:20px; font-weight:700; color:var(--texto);">{{ $preRegisto->codigo_protocolo }}</p>
                </div>
                <div>
                    @if($preRegisto->estado === 'confirmado')
                        <span class="badge badge-success">Confirmado</span>
                    @else
                        <span class="badge badge-warning">Inscrito por cadastrar</span>
                    @endif
                </div>
            </div>

            <div style="display:grid; gap:16px; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
                <div>
                    <h3 style="margin:0 0 10px; font-size:14px; color:var(--texto);">Dados pessoais</h3>
                    <table class="tabela">
                        <tbody>
                            <tr><th style="text-align:left; padding:8px 10px; width:42%;">Nome completo</th><td style="padding:8px 10px;">{{ $preRegisto->nome_completo }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Data de nascimento</th><td style="padding:8px 10px;">{{ optional($preRegisto->data_nascimento)->format('d/m/Y') ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Sexo</th><td style="padding:8px 10px;">{{ $preRegisto->sexo === 'M' ? 'Masculino' : ($preRegisto->sexo === 'F' ? 'Feminino' : '-') }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Tipo de documento</th><td style="padding:8px 10px;">{{ $preRegisto->tipo_documento ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Nº do documento</th><td style="padding:8px 10px;">{{ $preRegisto->numero_documento ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Telefone</th><td style="padding:8px 10px;">{{ $preRegisto->telefone ? '+258 '.$preRegisto->telefone : '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Email</th><td style="padding:8px 10px;">{{ $preRegisto->email ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Morada</th><td style="padding:8px 10px;">{{ $preRegisto->morada ?: '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div>
                    <h3 style="margin:0 0 10px; font-size:14px; color:var(--texto);">Curso e acesso</h3>
                    <table class="tabela">
                        <tbody>
                            <tr><th style="text-align:left; padding:8px 10px; width:42%;">Curso</th><td style="padding:8px 10px;">{{ $preRegisto->curso?->nome ? $preRegisto->curso->nome.' ('.$preRegisto->curso->codigo.')' : '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Regime</th><td style="padding:8px 10px;">{{ $preRegisto->regime ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Centro</th><td style="padding:8px 10px;">{{ $preRegisto->centro ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Utilizador (candidato)</th><td style="padding:8px 10px;">{{ $preRegisto->utilizador_consulta ?: '-' }}</td></tr>
                            <tr><th style="text-align:left; padding:8px 10px;">Submetido em</th><td style="padding:8px 10px;">{{ $preRegisto->created_at?->format('d/m/Y H:i') }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($preRegisto->estado === 'confirmado')
        <div class="card">
            <div class="card-body">
                <h3 style="margin:0 0 10px; font-size:16px; color:var(--texto);">Confirmação</h3>
                <p style="margin:0 0 8px; color:var(--texto-suave);">Este pré-registo já foi confirmado.</p>
                <table class="tabela" style="width:100%; max-width:700px; border-collapse:collapse;">
                    <tbody>
                        <tr><th style="text-align:left; padding:8px 10px; width:35%;">Confirmado em</th><td style="padding:8px 10px;">{{ optional($preRegisto->confirmado_em)->format('d/m/Y H:i') ?: '-' }}</td></tr>
                        <tr><th style="text-align:left; padding:8px 10px;">Confirmado por</th><td style="padding:8px 10px;">{{ $preRegisto->confirmadoPor?->nome ?? '-' }}</td></tr>
                        <tr><th style="text-align:left; padding:8px 10px;">Nº de estudante</th><td style="padding:8px 10px;">{{ $preRegisto->estudante?->numero_estudante ?? '-' }}</td></tr>
                        <tr><th style="text-align:left; padding:8px 10px;">Estudante</th>
                            <td style="padding:8px 10px;">
                                @if($preRegisto->estudante)
                                    <a href="{{ route('estudantes.show', $preRegisto->estudante) }}">{{ $preRegisto->estudante->nome_completo }}</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr><th style="text-align:left; padding:8px 10px;">Email de confirmação</th><td style="padding:8px 10px;">{{ optional($preRegisto->email_confirmacao_enviado_em)->format('d/m/Y H:i') ?: 'Não enviado' }}</td></tr>
                    </tbody>
                </table>

                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                    <div style="margin-top:16px;">
                        <form method="POST" action="{{ route('pre-registos.reenviar-email', $preRegisto) }}" onsubmit="return confirm('Reenviar email de confirmação para {{ $preRegisto->email ?: 'sem email' }}? (o email não inclui a senha temporária)');">
                            @csrf
                            <button type="submit" class="btn btn-secondary" @disabled(empty($preRegisto->email))>Reenviar email</button>
                        </form>
                        @if(empty($preRegisto->email))
                            <p style="margin:8px 0 0; font-size:13px; color:var(--texto-suave);">O candidato não tem email registado.</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @else
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <div class="card">
                <div class="card-body">
                    <h3 style="margin:0 0 8px; font-size:16px; color:var(--texto);">Confirmar inscrição</h3>
                    <p style="margin:0 0 16px; color:var(--texto-suave); font-size:14px; line-height:1.6;">
                        Ao confirmar, o sistema vai gerar o número de estudante (<code>PP.SSSS.AAAA</code>), criar a conta definitiva de acesso e marcar este pré-registo como confirmado. O acesso temporário do candidato será invalidado.
                    </p>

                    <form method="POST" action="{{ route('pre-registos.confirmar', $preRegisto) }}" onsubmit="return confirm('Confirmar este pré-registo e criar a conta do estudante?');">
                        @csrf
                        <div style="max-width:260px; margin-bottom:16px;">
                            <label class="form-label" for="ano_ingresso">Ano de ingresso</label>
                            <input class="form-input" id="ano_ingresso" name="ano_ingresso" type="number" min="2000" max="2100" value="{{ old('ano_ingresso', $anoIngressoPadrao) }}" required>
                            @error('ano_ingresso')
                                <p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Confirmar inscrição e criar estudante</button>
                    </form>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body">
                    <p style="margin:0; color:var(--texto-suave);">Apenas a Secretaria ou o Administrador pode confirmar este pré-registo.</p>
                </div>
            </div>
        @endif
    @endif
</x-layouts.app>
