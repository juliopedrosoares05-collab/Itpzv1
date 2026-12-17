<x-layouts.app title="Meu perfil">
    <x-pagina-titulo titulo="Meu perfil" subtitulo="Actualize os seus dados de contacto. O utilizador de acesso e o perfil são geridos pelo Administrador." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body" style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
            <div>
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Utilizador de acesso</p>
                <p style="margin:4px 0 0; font-weight:700;">{{ $utilizador->utilizador }}</p>
            </div>
            <div>
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Perfil</p>
                <p style="margin:4px 0 0; font-weight:700;">{{ $utilizador->perfilLabel() }}</p>
            </div>
            <div>
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                <p style="margin:4px 0 0;">
                    @if($utilizador->activo)
                        <span class="badge badge-success">Activo</span>
                    @else
                        <span class="badge badge-danger">Inactivo</span>
                    @endif
                </p>
            </div>
            <div>
                <p style="margin:0; color:var(--texto-suave); font-size:13px;">Último acesso</p>
                <p style="margin:4px 0 0; font-weight:700;">{{ $utilizador->ultimo_acesso_em?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('perfil.update') }}">
                @csrf
                @method('PUT')

                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div style="grid-column:1/-1;">
                        <label class="form-label" for="nome">Nome completo *</label>
                        <input class="form-input" id="nome" name="nome" value="{{ old('nome', $utilizador->nome) }}" required maxlength="255">
                        @error('nome')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label" for="email">Email @if($utilizador->requerDoisFactores()) (destino 2FA) @endif</label>
                        <input class="form-input" id="email" name="email" type="email" value="{{ old('email', $utilizador->email) }}" maxlength="255">
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label class="form-label" for="telefone">Telefone (contingência 2FA)</label>
                        <input class="form-input" id="telefone" name="telefone" value="{{ old('telefone', $utilizador->telefone) }}" maxlength="30" placeholder="+258...">
                        @error('telefone')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div style="grid-column:1/-1;">
                        <label class="form-label" for="senha_actual">Senha actual</label>
                        <input class="form-input" id="senha_actual" name="senha_actual" type="password" autocomplete="current-password">
                        @error('senha_actual')<div class="form-error">{{ $message }}</div>@enderror
                        <p style="margin:6px 0 0; color:var(--texto-suave); font-size:12px;">
                            Necessária quando altera o email ou o número de telefone. O email é o destino principal do 2FA.
                        </p>
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top:18px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('password.change') }}" class="btn btn-secondary">Alterar senha</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
