<x-layouts.app title="Editar matrícula">
    <x-pagina-titulo titulo="Editar matrícula" subtitulo="Actualizar dados da matrícula." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="margin-bottom:16px; display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estudante</p><p style="margin:4px 0 0; font-weight:600;">{{ $matricula->estudante?->numero_estudante }} - {{ $matricula->estudante?->nome_completo }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0; font-weight:600;">{{ $matricula->anoLectivo?->nome }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nº matrícula</p><p style="margin:4px 0 0; font-weight:600;">{{ $matricula->numero_matricula }}</p></div>
            </div>

            <form method="POST" action="{{ route('matriculas.update', $matricula) }}" style="display:grid; gap:14px; max-width:980px;">
                @csrf
                @method('PUT')
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                    <div>
                        <label class="form-label" for="curso_id">Curso *</label>
                        <select class="form-input" id="curso_id" name="curso_id" required>
                            @foreach($cursos as $curso)
                                <option value="{{ $curso->id }}" @selected(old('curso_id', $matricula->curso_id) == $curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                            @endforeach
                        </select>
                        @error('curso_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="nivel_academico_id">Nível/classe *</label>
                        <select class="form-input" id="nivel_academico_id" name="nivel_academico_id" required>
                            @foreach($niveis as $nivel)
                                <option value="{{ $nivel->id }}" @selected(old('nivel_academico_id', $matricula->nivel_academico_id) == $nivel->id)>{{ $nivel->curso?->codigo }} — {{ $nivel->nome }}</option>
                            @endforeach
                        </select>
                        @error('nivel_academico_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="turma_id">Turma (opcional)</label>
                        <select class="form-input" id="turma_id" name="turma_id">
                            <option value="">Sem turma</option>
                            @foreach($turmas as $turma)
                                <option value="{{ $turma->id }}" @selected(old('turma_id', $matricula->turma_id) == $turma->id)>{{ $turma->anoLectivo?->nome }} — {{ $turma->curso?->codigo }} — {{ $turma->nome }} ({{ $turma->codigo }})</option>
                            @endforeach
                        </select>
                        @error('turma_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="data_matricula">Data da matrícula *</label>
                        <input class="form-input" id="data_matricula" name="data_matricula" type="date" value="{{ old('data_matricula', optional($matricula->data_matricula)->format('Y-m-d')) }}" required>
                        @error('data_matricula')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="form-label" for="observacoes">Observações</label>
                    <input class="form-input" id="observacoes" name="observacoes" value="{{ old('observacoes', $matricula->observacoes) }}" maxlength="500">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
