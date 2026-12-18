<x-layouts.app title="Nova turma">
    <x-pagina-titulo titulo="Nova turma" subtitulo="Registar uma turma." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('turmas.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('turmas.store') }}" style="display:grid; gap:14px; max-width:900px;">
                @csrf
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="ano_lectivo_id">Ano lectivo *</label>
                        <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($anos as $ano)
                                <option value="{{ $ano->id }}" @selected(old('ano_lectivo_id') == $ano->id)>{{ $ano->nome }}{{ $ano->actual ? ' (actual)' : '' }}</option>
                            @endforeach
                        </select>
                        @error('ano_lectivo_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="curso_id">Curso *</label>
                        <select class="form-input" id="curso_id" name="curso_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($cursos as $curso)
                                <option value="{{ $curso->id }}" @selected(old('curso_id') == $curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                            @endforeach
                        </select>
                        @error('curso_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="nivel_academico_id">Nível/classe *</label>
                        <select class="form-input" id="nivel_academico_id" name="nivel_academico_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($niveis as $nivel)
                                <option value="{{ $nivel->id }}" data-curso-id="{{ $nivel->curso_id }}" @selected(old('nivel_academico_id') == $nivel->id)>{{ $nivel->curso?->codigo }} — {{ $nivel->nome }}</option>
                            @endforeach
                        </select>
                        @error('nivel_academico_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        <p style="margin:6px 0 0; color:var(--texto-suave); font-size:12px;">O nível deve pertencer ao curso seleccionado.</p>
                    </div>
                </div>
                <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div>
                        <label class="form-label" for="codigo">Código da turma *</label>
                        <input class="form-input" id="codigo" name="codigo" value="{{ old('codigo') }}" placeholder="Ex.: TMG1-A-2026" required>
                        @error('codigo')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="nome">Nome *</label>
                        <input class="form-input" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Ex.: TMG 1º Ano A" required>
                        @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="turno">Turno</label>
                        <input class="form-input" id="turno" name="turno" value="{{ old('turno') }}" placeholder="Ex.: Manhã / Tarde">
                        @error('turno')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label" for="capacidade">Capacidade</label>
                        <input class="form-input" id="capacidade" name="capacidade" type="number" min="1" max="500" value="{{ old('capacidade') }}">
                        @error('capacidade')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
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

    <script>
        (function () {
            var curso = document.getElementById('curso_id');
            var nivel = document.getElementById('nivel_academico_id');
            if (!curso || !nivel) {
                return;
            }

            function filtrarNiveis() {
                var primeiro = '';

                Array.prototype.forEach.call(nivel.options, function (opcao) {
                    if (!opcao.value) {
                        return;
                    }

                    var permitido = !curso.value || opcao.getAttribute('data-curso-id') === curso.value;
                    opcao.hidden = !permitido;
                    opcao.disabled = !permitido;

                    if (permitido && !primeiro) {
                        primeiro = opcao.value;
                    }
                });

                var actual = nivel.options[nivel.selectedIndex];
                if (!curso.value || !actual || actual.hidden) {
                    nivel.value = primeiro || '';
                }
            }

            curso.addEventListener('change', filtrarNiveis);
            filtrarNiveis();
        })();
    </script>
</x-layouts.app>
