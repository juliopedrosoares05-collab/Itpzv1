@php
    $e = $estudante ?? null;
@endphp

<div style="display:grid; gap:14px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
    <div style="grid-column:1/-1;">
        <label class="form-label" for="nome_completo">Nome completo *</label>
        <input class="form-input" id="nome_completo" name="nome_completo" value="{{ old('nome_completo', $e?->nome_completo) }}" required>
        @error('nome_completo')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="sexo">Sexo</label>
        <select class="form-input" id="sexo" name="sexo">
            <option value="">--</option>
            <option value="M" @selected(old('sexo', $e?->sexo)==='M')>Masculino</option>
            <option value="F" @selected(old('sexo', $e?->sexo)==='F')>Feminino</option>
        </select>
        @error('sexo')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="data_nascimento">Data de nascimento</label>
        <input class="form-input" id="data_nascimento" name="data_nascimento" type="date" value="{{ old('data_nascimento', optional($e?->data_nascimento)->format('Y-m-d')) }}">
        @error('data_nascimento')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="estado_civil">Estado civil</label>
        <input class="form-input" id="estado_civil" name="estado_civil" value="{{ old('estado_civil', $e?->estado_civil) }}">
    </div>

    <div>
        <label class="form-label" for="bi_numero">Nº BI / Documento</label>
        <input class="form-input" id="bi_numero" name="bi_numero" value="{{ old('bi_numero', $e?->bi_numero) }}">
        @error('bi_numero')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="nuit">NUIT</label>
        <input class="form-input" id="nuit" name="nuit" value="{{ old('nuit', $e?->nuit) }}">
    </div>

    <div>
        <label class="form-label" for="telefone">Telefone</label>
        <input class="form-input" id="telefone" name="telefone" value="{{ old('telefone', $e?->telefone) }}">
        @error('telefone')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="email">Email</label>
        <input class="form-input" id="email" name="email" type="email" value="{{ old('email', $e?->email) }}">
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="naturalidade">Naturalidade</label>
        <input class="form-input" id="naturalidade" name="naturalidade" value="{{ old('naturalidade', $e?->naturalidade) }}">
    </div>

    <div>
        <label class="form-label" for="provincia">Província</label>
        <input class="form-input" id="provincia" name="provincia" value="{{ old('provincia', $e?->provincia) }}">
    </div>

    <div>
        <label class="form-label" for="distrito">Distrito</label>
        <input class="form-input" id="distrito" name="distrito" value="{{ old('distrito', $e?->distrito) }}">
    </div>

    <div style="grid-column:1/-1;">
        <label class="form-label" for="morada">Morada</label>
        <input class="form-input" id="morada" name="morada" value="{{ old('morada', $e?->morada) }}">
    </div>

    <div>
        <label class="form-label" for="nome_pai">Nome do pai</label>
        <input class="form-input" id="nome_pai" name="nome_pai" value="{{ old('nome_pai', $e?->nome_pai) }}">
    </div>

    <div>
        <label class="form-label" for="nome_mae">Nome da mãe</label>
        <input class="form-input" id="nome_mae" name="nome_mae" value="{{ old('nome_mae', $e?->nome_mae) }}">
    </div>

    <div>
        <label class="form-label" for="curso_id">Curso *</label>
        @if($e)
            <input class="form-input" value="{{ $e->curso?->codigo }} - {{ $e->curso?->nome }}" disabled>
            <div class="form-help">O curso não é alterado (número de estudante já gerado).</div>
        @else
            <select class="form-input" id="curso_id" name="curso_id" required>
                <option value="">Seleccione...</option>
                @foreach($cursos as $curso)
                    <option value="{{ $curso->id }}" @selected((string)old('curso_id') === (string)$curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                @endforeach
            </select>
        @endif
        @error('curso_id')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="ano_ingresso">Ano de ingresso *</label>
        @if($e)
            <input class="form-input" value="{{ $e->ano_ingresso }}" disabled>
        @else
            <input class="form-input" id="ano_ingresso" name="ano_ingresso" type="number" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('ano_ingresso', date('Y')) }}" required>
        @endif
        @error('ano_ingresso')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div>
        <label class="form-label" for="regime">Regime</label>
        <select class="form-input" id="regime" name="regime">
            <option value="">--</option>
            @foreach(['Laboral','Pós-laboral','Regular'] as $op)
                <option value="{{ $op }}" @selected(old('regime', $e?->regime)===$op)>{{ $op }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="form-label" for="turno">Turno</label>
        <select class="form-input" id="turno" name="turno">
            <option value="">--</option>
            @foreach(['Manhã','Tarde','Noite'] as $op)
                <option value="{{ $op }}" @selected(old('turno', $e?->turno)===$op)>{{ $op }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="form-label" for="centro">Centro</label>
        <input class="form-input" id="centro" name="centro" value="{{ old('centro', $e?->centro ?? 'Mocuba') }}">
    </div>

    <div style="grid-column:1/-1;">
        <label class="form-label" for="observacoes">Observações</label>
        <textarea class="form-input" id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $e?->observacoes) }}</textarea>
    </div>

    @if(!$e)
        <div>
            <label class="form-label" for="senha">Senha inicial da conta (opcional)</label>
            <input class="form-input" id="senha" name="senha" type="password" autocomplete="new-password" placeholder="Padrão: Estudante@123">
            <div class="form-help">Se vazio, será usada a senha padrão e o estudante deverá alterar no primeiro acesso.</div>
            @error('senha')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="senha_confirmation">Confirmar senha</label>
            <input class="form-input" id="senha_confirmation" name="senha_confirmation" type="password" autocomplete="new-password">
        </div>
    @endif
</div>
