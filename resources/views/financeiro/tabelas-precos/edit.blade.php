<x-layouts.app title="Editar preço">
    <x-pagina-titulo titulo="Editar preço" subtitulo="Actualizar valor do emolumento." />
    <div style="margin-bottom:12px;"><a href="{{ route('financeiro.tabelas-precos.index') }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('financeiro.tabelas-precos.update', $preco) }}" style="display:grid; gap:14px; max-width:760px;">
            @csrf @method('PUT')
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div>
                    <label class="form-label" for="tipo_emolumento_id">Emolumento *</label>
                    <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id" required>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @selected(old('tipo_emolumento_id', $preco->tipo_emolumento_id) == $tipo->id)>{{ $tipo->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="curso_id">Curso (opcional)</label>
                    <select class="form-input" id="curso_id" name="curso_id">
                        <option value="">Todos os cursos</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}" @selected(old('curso_id', $preco->curso_id) == $curso->id)>{{ $curso->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="ano_lectivo_id">Ano lectivo (opcional)</label>
                    <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id">
                        <option value="">Todos</option>
                        @foreach($anos as $ano)
                            <option value="{{ $ano->id }}" @selected(old('ano_lectivo_id', $preco->ano_lectivo_id) == $ano->id)>{{ $ano->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="valor_mzn">Valor (MZN) *</label>
                    <input class="form-input" id="valor_mzn" name="valor_mzn" type="number" step="0.01" min="0.01" value="{{ old('valor_mzn', number_format($preco->valor_centavos / 100, 2, '.', '')) }}" required>
                    @error('valor_mzn')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
            </div>
            <label style="display:flex; gap:8px; align-items:center; font-size:14px;"><input type="checkbox" name="activo" value="1" @checked(old('activo', $preco->activo))> Activo</label>
            <div><button type="submit" class="btn btn-primary">Guardar alterações</button></div>
        </form>
    </div></div>
</x-layouts.app>
