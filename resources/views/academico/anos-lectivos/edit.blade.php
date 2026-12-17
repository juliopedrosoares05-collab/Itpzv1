<x-layouts.app title="Editar ano lectivo">
    <x-pagina-titulo titulo="Editar ano lectivo" subtitulo="Actualizar dados do ano lectivo." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('anos-lectivos.show', $anoLectivo) }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('anos-lectivos.update', $anoLectivo) }}" style="display:grid; gap:14px; max-width:720px;">
                @csrf
                @method('PUT')
                <div>
                    <label class="form-label" for="nome">Ano lectivo *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome', $anoLectivo->nome) }}" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="data_inicio">Data de início</label>
                        <input class="form-input" id="data_inicio" name="data_inicio" type="date" value="{{ old('data_inicio', optional($anoLectivo->data_inicio)->format('Y-m-d')) }}">
                        @error('data_inicio')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="data_fim">Data de fim</label>
                        <input class="form-input" id="data_fim" name="data_fim" type="date" value="{{ old('data_fim', optional($anoLectivo->data_fim)->format('Y-m-d')) }}">
                        @error('data_fim')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div style="display:flex; gap:18px; flex-wrap:wrap;">
                    <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                        <input type="checkbox" name="actual" value="1" @checked(old('actual', $anoLectivo->actual))> Ano lectivo actual
                    </label>
                    <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                        <input type="checkbox" name="activo" value="1" @checked(old('activo', $anoLectivo->activo))> Activo
                    </label>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
