<x-layouts.app title="Novo tipo de emolumento">
    <x-pagina-titulo titulo="Novo tipo de emolumento" subtitulo="Registar um tipo de cobrança/emolumento." />
    <div style="margin-bottom:12px;"><a href="{{ route('financeiro.tipos-emolumento.index') }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('financeiro.tipos-emolumento.store') }}" style="display:grid; gap:14px; max-width:720px;">
            @csrf
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div>
                    <label class="form-label" for="codigo">Código *</label>
                    <input class="form-input" id="codigo" name="codigo" value="{{ old('codigo') }}" required maxlength="30" placeholder="Ex.: MATRICULA">
                    @error('codigo')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="nome">Nome *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome') }}" required maxlength="120" placeholder="Ex.: Taxa de matrícula">
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="form-label" for="descricao">Descrição</label>
                <input class="form-input" id="descricao" name="descricao" value="{{ old('descricao') }}" maxlength="255">
            </div>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="permite_auto_servico_aluno" value="1" @checked(old('permite_auto_servico_aluno'))> Permitir que o aluno gere esta referência</label>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="activo" value="1" @checked(old('activo', true))> Activo</label>
            <div><button type="submit" class="btn btn-primary">Guardar</button></div>
        </form>
    </div></div>
</x-layouts.app>
