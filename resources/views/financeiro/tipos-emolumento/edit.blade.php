<x-layouts.app title="Editar tipo de emolumento">
    <x-pagina-titulo titulo="Editar tipo de emolumento" subtitulo="Actualizar dados do emolumento." />
    <div style="margin-bottom:12px;"><a href="{{ route('financeiro.tipos-emolumento.index') }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('financeiro.tipos-emolumento.update', $tipo) }}" style="display:grid; gap:14px; max-width:720px;">
            @csrf @method('PUT')
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div>
                    <label class="form-label" for="codigo">Código *</label>
                    <input class="form-input" id="codigo" name="codigo" value="{{ old('codigo', $tipo->codigo) }}" required maxlength="30">
                    @error('codigo')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="nome">Nome *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome', $tipo->nome) }}" required maxlength="120">
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="form-label" for="descricao">Descrição</label>
                <input class="form-input" id="descricao" name="descricao" value="{{ old('descricao', $tipo->descricao) }}" maxlength="255">
            </div>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="permite_auto_servico_aluno" value="1" @checked(old('permite_auto_servico_aluno', $tipo->permite_auto_servico_aluno))> Permitir que o aluno gere esta referência</label>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="activo" value="1" @checked(old('activo', $tipo->activo))> Activo</label>
            <div><button type="submit" class="btn btn-primary">Guardar alterações</button></div>
        </form>
    </div></div>
</x-layouts.app>
