@php
    $u = $user ?? null;
    $activo = old('activo', $u?->activo ?? true);
@endphp

<div style="display:grid; gap:14px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
    <div style="grid-column:1/-1;">
        <label class="form-label" for="nome">Nome completo *</label>
        <input class="form-input" id="nome" name="nome" value="{{ old('nome', $u?->nome) }}" required maxlength="255">
        @error('nome')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="utilizador">Utilizador *</label>
        <input class="form-input" id="utilizador" name="utilizador" value="{{ old('utilizador', $u?->utilizador) }}" required maxlength="50" autocomplete="off">
        @error('utilizador')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="perfil">Perfil *</label>
        <select class="form-input" id="perfil" name="perfil" required>
            <option value="">-- Selecione --</option>
            @foreach($perfis as $item)
                <option value="{{ $item['name'] }}" @selected(old('perfil', $u?->perfilActual()) === $item['name'])>{{ $item['label'] }}</option>
            @endforeach
        </select>
        @error('perfil')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="email">Email (destino 2FA para Administração, Direção, Secretaria, Tesouraria e Professor)</label>
        <input class="form-input" id="email" name="email" type="email" value="{{ old('email', $u?->email) }}" maxlength="255">
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="telefone">Telefone (contingência 2FA)</label>
        <input class="form-input" id="telefone" name="telefone" value="{{ old('telefone', $u?->telefone) }}" maxlength="30" placeholder="+258...">
        @error('telefone')<div class="form-error">{{ $message }}</div>@enderror
        <p style="margin:6px 0 0; color:var(--texto-suave); font-size:12px;">Opcional. Usado apenas se não houver email registado.</p>
    </div>

    <div>
        <label class="form-label" for="senha">{{ $u ? 'Nova senha (opcional)' : 'Senha inicial *' }}</label>
        <input class="form-input" id="senha" name="senha" type="password" autocomplete="new-password" @required(! $u)>
        @error('senha')<div class="form-error">{{ $message }}</div>@enderror
        <p style="margin:6px 0 0; color:var(--texto-suave); font-size:12px;">Mínimo 8 caracteres. O utilizador terá de a alterar no primeiro acesso.</p>
    </div>

    <div style="grid-column:1/-1;">
        <input type="hidden" name="activo" value="0">
        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" name="activo" value="1" @checked((bool) $activo)>
            <span>Conta activa</span>
        </label>
    </div>
</div>
