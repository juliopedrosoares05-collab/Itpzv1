<x-layouts.app title="Editar avaliação">
    <x-pagina-titulo titulo="Editar avaliação" subtitulo="Actualizar dados da avaliação." />
    <div style="margin-bottom:12px;"><a href="{{ route('avaliacoes.show', $avaliacao) }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('avaliacoes.update', $avaliacao) }}" style="display:grid; gap:14px; max-width:900px;">
            @csrf @method('PUT')
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                <div>
                    <label class="form-label" for="turma_id">Turma *</label>
                    <select class="form-input" id="turma_id" name="turma_id" required>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id }}" @selected(old('turma_id', $avaliacao->turma_id) == $turma->id)>{{ $turma->anoLectivo?->nome }} - {{ $turma->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="disciplina_id">Disciplina *</label>
                    <select class="form-input" id="disciplina_id" name="disciplina_id" required>
                        @foreach($disciplinas as $d)
                            <option value="{{ $d->id }}" @selected(old('disciplina_id', $avaliacao->disciplina_id) == $d->id)>{{ $d->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="periodo_academico_id">Período (opcional)</label>
                    <select class="form-input" id="periodo_academico_id" name="periodo_academico_id">
                        <option value="">-</option>
                        @foreach($periodos as $p)
                            <option value="{{ $p->id }}" @selected(old('periodo_academico_id', $avaliacao->periodo_academico_id) == $p->id)>{{ $p->anoLectivo?->nome }} - {{ $p->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                <div>
                    <label class="form-label" for="nome">Nome da avaliação *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome', $avaliacao->nome) }}" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="peso">Peso *</label>
                    <input class="form-input" id="peso" name="peso" type="number" step="0.01" min="0.01" max="100" value="{{ old('peso', $avaliacao->peso) }}" required>
                </div>
                <div>
                    <label class="form-label" for="data_avaliacao">Data</label>
                    <input class="form-input" id="data_avaliacao" name="data_avaliacao" type="date" value="{{ old('data_avaliacao', optional($avaliacao->data_avaliacao)->format('Y-m-d')) }}">
                </div>
            </div>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="activo" value="1" @checked(old('activo', $avaliacao->activo))> Activa</label>
            <div><button type="submit" class="btn btn-primary">Guardar alterações</button></div>
        </form>
    </div></div>
</x-layouts.app>
