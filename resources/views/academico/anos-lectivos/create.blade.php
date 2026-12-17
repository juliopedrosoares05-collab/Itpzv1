<x-layouts.app title="Novo ano lectivo">
    <x-pagina-titulo titulo="Novo ano lectivo" subtitulo="Registar um ano lectivo." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('anos-lectivos.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('anos-lectivos.store') }}" style="display:grid; gap:14px; max-width:720px;">
                @csrf
                <div>
                    <label class="form-label" for="nome">Ano lectivo *</label>
                    <input class="form-input" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Ex.: 2026" required>
                    @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="data_inicio">Data de início</label>
                        <input class="form-input" id="data_inicio" name="data_inicio" type="date" value="{{ old('data_inicio') }}">
                        @error('data_inicio')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="data_fim">Data de fim</label>
                        <input class="form-input" id="data_fim" name="data_fim" type="date" value="{{ old('data_fim') }}">
                        @error('data_fim')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div style="display:flex; gap:18px; flex-wrap:wrap;">
                    <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                        <input type="checkbox" name="actual" value="1" @checked(old('actual'))> Definir como ano lectivo actual
                    </label>
                    <label style="display:flex; gap:8px; align-items:center; font-size:14px;">
                        <input type="checkbox" name="activo" value="1" @checked(old('activo', true))> Activo
                    </label>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
