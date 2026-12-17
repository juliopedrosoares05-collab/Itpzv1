<x-layouts.app title="Nova matrícula">
    <x-pagina-titulo titulo="Nova matrícula" subtitulo="Matricular estudante num ano lectivo." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('matriculas.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('matriculas.store') }}" style="display:grid; gap:14px; max-width:980px;">
                @csrf
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                    <div>
                        <label class="form-label" for="estudante_id">Estudante *</label>
                        <select class="form-input" id="estudante_id" name="estudante_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($estudantes as $est)
                                <option value="{{ $est->id }}" @selected(old('estudante_id') == $est->id)>{{ $est->numero_estudante }} - {{ $est->nome_completo }}</option>
                            @endforeach
                        </select>
                        @error('estudante_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="ano_lectivo_id">Ano lectivo *</label>
                        <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($anos as $ano)
                                <option value="{{ $ano->id }}" @selected(old('ano_lectivo_id') == $ano->id)>{{ $ano->nome }}{{ $ano->actual ? ' (actual)' : '' }}</option>
                            @endforeach
                        </select>
                        @error('ano_lectivo_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="data_matricula">Data da matrícula *</label>
                        <input class="form-input" id="data_matricula" name="data_matricula" type="date" value="{{ old('data_matricula', now()->toDateString()) }}" required>
                        @error('data_matricula')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                    <div>
                        <label class="form-label" for="curso_id">Curso *</label>
                        <select class="form-input" id="curso_id" name="curso_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($cursos as $curso)
                                <option value="{{ $curso->id }}" @selected(old('curso_id') == $curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                            @endforeach
                        </select>
                        @error('curso_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="nivel_academico_id">Nível/classe *</label>
                        <select class="form-input" id="nivel_academico_id" name="nivel_academico_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($niveis as $nivel)
                                <option value="{{ $nivel->id }}" @selected(old('nivel_academico_id') == $nivel->id)>{{ $nivel->curso?->codigo }} — {{ $nivel->nome }}</option>
                            @endforeach
                        </select>
                        @error('nivel_academico_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="turma_id">Turma (opcional)</label>
                        <select class="form-input" id="turma_id" name="turma_id">
                            <option value="">Sem turma</option>
                            @foreach($turmas as $turma)
                                <option value="{{ $turma->id }}" @selected(old('turma_id') == $turma->id)>{{ $turma->anoLectivo?->nome }} — {{ $turma->curso?->codigo }} — {{ $turma->nome }} ({{ $turma->codigo }})</option>
                            @endforeach
                        </select>
                        @error('turma_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        <p style="margin:6px 0 0; color:var(--texto-suave); font-size:12px;">Se indicar turma, ela deve corresponder ao ano lectivo, curso e nível.</p>
                    </div>
                </div>

                <div>
                    <label class="form-label" for="observacoes">Observações</label>
                    <input class="form-input" id="observacoes" name="observacoes" value="{{ old('observacoes') }}" maxlength="500">
                    @error('observacoes')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Registar matrícula</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
