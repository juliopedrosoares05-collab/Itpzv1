<x-layouts.app title="Novo curso">
    <x-pagina-titulo titulo="Novo curso" subtitulo="Registar um curso." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('cursos.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('cursos.store') }}" style="display:grid; gap:14px; max-width:760px;">
                @csrf
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="codigo">Código *</label>
                        <input class="form-input" id="codigo" name="codigo" value="{{ old('codigo') }}" placeholder="Ex.: TMG" required>
                        @error('codigo')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="prefixo_matricula">Prefixo matrícula (2 dígitos) *</label>
                        <input class="form-input" id="prefixo_matricula" name="prefixo_matricula" value="{{ old('prefixo_matricula') }}" placeholder="Ex.: 01" maxlength="2" required>
                        @error('prefixo_matricula')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="duracao_anos">Duração (anos)</label>
                        <input class="form-input" id="duracao_anos" name="duracao_anos" type="number" min="1" max="10" value="{{ old('duracao_anos') }}">
                        @error('duracao_anos')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="form-label" for="nome">Nome do curso *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Ex.: Técnico de Medicina Geral" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="descricao">Descrição</label>
                    <input class="form-input" id="descricao" name="descricao" value="{{ old('descricao') }}" placeholder="Opcional">
                    @error('descricao')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                    <input type="checkbox" name="activo" value="1" @checked(old('activo', true))> Activo
                </label>
                <div>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
