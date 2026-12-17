<x-layouts.app title="Nova disciplina">
    <x-pagina-titulo titulo="Nova disciplina" subtitulo="Registar uma disciplina no catálogo." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('disciplinas.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('disciplinas.store') }}" style="display:grid; gap:14px; max-width:720px;">
                @csrf
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="codigo">Código</label>
                        <input class="form-input" id="codigo" name="codigo" value="{{ old('codigo') }}" placeholder="Ex.: ANAT101">
                        @error('codigo')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="carga_horaria">Carga horária (horas)</label>
                        <input class="form-input" id="carga_horaria" name="carga_horaria" type="number" min="1" max="2000" value="{{ old('carga_horaria') }}">
                        @error('carga_horaria')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="form-label" for="nome">Nome *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome') }}" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                    <input type="checkbox" name="activo" value="1" @checked(old('activo', true))> Activa
                </label>
                <div>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
