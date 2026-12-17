<x-layouts.app title="Editar curso">
    <x-pagina-titulo titulo="Editar curso" subtitulo="Actualizar dados do curso." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('cursos.show', $curso) }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('cursos.update', $curso) }}" style="display:grid; gap:14px; max-width:760px;">
                @csrf
                @method('PUT')
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="codigo">Código *</label>
                        <input class="form-input" id="codigo" name="codigo" value="{{ old('codigo', $curso->codigo) }}" required>
                        @error('codigo')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="prefixo_matricula">Prefixo matrícula (2 dígitos) *</label>
                        <input class="form-input" id="prefixo_matricula" name="prefixo_matricula" value="{{ old('prefixo_matricula', $curso->prefixo_matricula) }}" maxlength="2" required>
                        @error('prefixo_matricula')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        <p style="margin:6px 0 0; color:var(--texto-suave); font-size:12px;">Usado na geração do nº de estudante (PP.SSSS.AAAA). Não alterar se já existirem estudantes.</p>
                    </div>
                    <div>
                        <label class="form-label" for="duracao_anos">Duração (anos)</label>
                        <input class="form-input" id="duracao_anos" name="duracao_anos" type="number" min="1" max="10" value="{{ old('duracao_anos', $curso->duracao_anos) }}">
                        @error('duracao_anos')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="form-label" for="nome">Nome do curso *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome', $curso->nome) }}" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="descricao">Descrição</label>
                    <input class="form-input" id="descricao" name="descricao" value="{{ old('descricao', $curso->descricao) }}">
                    @error('descricao')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                    <input type="checkbox" name="activo" value="1" @checked(old('activo', $curso->activo))> Activo
                </label>
                <div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
