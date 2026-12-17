<x-layouts.app title="Nova avaliação">
    <x-pagina-titulo titulo="Nova avaliação" subtitulo="Definir uma avaliação para uma turma e disciplina." />
    <div style="margin-bottom:12px;"><a href="{{ route('avaliacoes.index') }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('avaliacoes.store') }}" style="display:grid; gap:14px; max-width:900px;">
            @csrf
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                <div>
                    <label class="form-label" for="turma_id">Turma *</label>
                    <select class="form-input" id="turma_id" name="turma_id" required>
                        <option value="">Seleccionar...</option>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id }}" @selected(old('turma_id') == $turma->id)>{{ $turma->anoLectivo?->nome }} - {{ $turma->nome }}</option>
                        @endforeach
                    </select>
                    @error('turma_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="disciplina_id">Disciplina *</label>
                    <select class="form-input" id="disciplina_id" name="disciplina_id" required>
                        <option value="">Seleccionar...</option>
                        @foreach($disciplinas as $d)
                            <option value="{{ $d->id }}" @selected(old('disciplina_id') == $d->id)>{{ $d->nome }}</option>
                        @endforeach
                    </select>
                    @error('disciplina_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="periodo_academico_id">Período (opcional)</label>
                    <select class="form-input" id="periodo_academico_id" name="periodo_academico_id">
                        <option value="">-</option>
                        @foreach($periodos as $p)
                            <option value="{{ $p->id }}" @selected(old('periodo_academico_id') == $p->id)>{{ $p->anoLectivo?->nome }} - {{ $p->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                <div>
                    <label class="form-label" for="nome">Nome da avaliação *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Ex.: Teste 1" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="peso">Peso *</label>
                    <input class="form-input" id="peso" name="peso" type="number" step="0.01" min="0.01" max="100" value="{{ old('peso', '1.00') }}" required>
                    @error('peso')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="data_avaliacao">Data</label>
                    <input class="form-input" id="data_avaliacao" name="data_avaliacao" type="date" value="{{ old('data_avaliacao') }}">
                </div>
            </div>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="activo" value="1" @checked(old('activo', true))> Activa</label>
            <div><button type="submit" class="btn btn-primary">Guardar</button></div>
        </form>
    </div></div>
</x-layouts.app>
