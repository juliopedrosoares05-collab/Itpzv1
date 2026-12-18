@csrf
<div style="display:grid; gap:16px; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));">
    <div class="form-grupo" style="grid-column:1 / -1;">
        <label class="form-label" for="nome">Nome da janela <span style="color:var(--perigo);">*</span></label>
        <input class="form-input" id="nome" name="nome" value="{{ old('nome', $janela->nome ?? '') }}" required maxlength="120" placeholder="Ex.: 1.º ingresso 2026">
        @error('nome') <p class="form-erro">{{ $message }}</p> @enderror
    </div>

    <div class="form-grupo">
        <label class="form-label" for="ano">Ano <span style="color:var(--perigo);">*</span></label>
        <select class="form-input" id="ano" name="ano" required>
            <option value="">Seleccione o ano</option>
            @foreach($anos as $ano)
                <option value="{{ $ano }}" @selected((string) old('ano', $janela->ano ?? now()->format('Y')) === (string) $ano)>{{ $ano }}</option>
            @endforeach
        </select>
        @error('ano') <p class="form-erro">{{ $message }}</p> @enderror
    </div>

    <div class="form-grupo">
        <label class="form-label" for="semestre">Semestre <span style="color:var(--perigo);">*</span></label>
        <select class="form-input" id="semestre" name="semestre" required>
            <option value="">Seleccione o semestre</option>
            @foreach($semestres as $valor => $label)
                <option value="{{ $valor }}" @selected((string) old('semestre', $janela->semestre ?? '') === (string) $valor)>{{ $label }}</option>
            @endforeach
        </select>
        @error('semestre') <p class="form-erro">{{ $message }}</p> @enderror
    </div>

    <div class="form-grupo">
        <label class="form-label" for="inicio_em">Abertura <span style="color:var(--perigo);">*</span></label>
        <input class="form-input" id="inicio_em" name="inicio_em" type="datetime-local"
               value="{{ old('inicio_em', isset($janela?->inicio_em) ? $janela->inicio_em->format('Y-m-d\TH:i') : '') }}" required>
        @error('inicio_em') <p class="form-erro">{{ $message }}</p> @enderror
    </div>

    <div class="form-grupo">
        <label class="form-label" for="fim_em">Fecho <span style="color:var(--perigo);">*</span></label>
        <input class="form-input" id="fim_em" name="fim_em" type="datetime-local"
               value="{{ old('fim_em', isset($janela?->fim_em) ? $janela->fim_em->format('Y-m-d\TH:i') : '') }}" required>
        @error('fim_em') <p class="form-erro">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-grupo" style="margin-top:16px;">
    <label style="display:flex; gap:8px; align-items:center; font-size:14px; color:var(--texto);">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', $janela->activo ?? true))>
        Janela activa
    </label>
    <p style="margin:6px 0 0; font-size:13px; color:var(--texto-suave);">Se desactivada, a inscrição pública fica encerrada mesmo dentro das datas.</p>
</div>
