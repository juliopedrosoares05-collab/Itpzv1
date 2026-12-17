<x-layouts.app title="Ano lectivo {{ $anoLectivo->nome }}">
    <x-pagina-titulo titulo="Ano lectivo {{ $anoLectivo->nome }}" subtitulo="Detalhes e períodos académicos." />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('anos-lectivos.index') }}" class="btn btn-secondary">← Voltar</a>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('anos-lectivos.edit', $anoLectivo) }}" class="btn btn-secondary">Editar</a>
        @endif
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0; font-weight:700;">{{ $anoLectivo->nome }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data de início</p><p style="margin:4px 0 0;">{{ optional($anoLectivo->data_inicio)->format('d/m/Y') ?: '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Data de fim</p><p style="margin:4px 0 0;">{{ optional($anoLectivo->data_fim)->format('d/m/Y') ?: '-' }}</p></div>
                <div>
                    <p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                    <p style="margin:4px 0 0;">
                        @if($anoLectivo->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif
                        @if($anoLectivo->actual)<span class="badge badge-info" style="margin-left:6px;">Actual</span>@endif
                    </p>
                </div>
            </div>

            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                <div style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
                    @unless($anoLectivo->actual)
                        <form method="POST" action="{{ route('anos-lectivos.actual', $anoLectivo) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-secondary">Definir como actual</button>
                        </form>
                    @endunless
                    <form method="POST" action="{{ route('anos-lectivos.estado', $anoLectivo) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-secondary">{{ $anoLectivo->activo ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Períodos académicos</h3>

            <div style="overflow-x:auto;">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:10px 12px;">Ordem</th>
                            <th style="text-align:left; padding:10px 12px;">Nome</th>
                            <th style="text-align:left; padding:10px 12px;">Início</th>
                            <th style="text-align:left; padding:10px 12px;">Fim</th>
                            <th style="text-align:left; padding:10px 12px;">Estado</th>
                            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                <th style="text-align:left; padding:10px 12px;">Acções</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anoLectivo->periodos as $periodo)
                            <tr>
                                <td style="padding:10px 12px;">{{ $periodo->ordem }}</td>
                                <td style="padding:10px 12px;">{{ $periodo->nome }}</td>
                                <td style="padding:10px 12px;">{{ optional($periodo->data_inicio)->format('d/m/Y') ?: '-' }}</td>
                                <td style="padding:10px 12px;">{{ optional($periodo->data_fim)->format('d/m/Y') ?: '-' }}</td>
                                <td style="padding:10px 12px;">
                                    @if($periodo->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif
                                </td>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <td style="padding:10px 12px;">
                                        <details>
                                            <summary class="btn btn-secondary btn-sm" style="cursor:pointer; display:inline-flex;">Editar</summary>
                                            <form method="POST" action="{{ route('anos-lectivos.periodos.update', [$anoLectivo, $periodo]) }}" style="margin-top:10px; display:grid; gap:8px; min-width:260px;">
                                                @csrf @method('PUT')
                                                <input class="form-input" name="nome" value="{{ $periodo->nome }}" required placeholder="Nome">
                                                <input class="form-input" name="ordem" type="number" min="1" max="20" value="{{ $periodo->ordem }}" placeholder="Ordem">
                                                <input class="form-input" name="data_inicio" type="date" value="{{ optional($periodo->data_inicio)->format('Y-m-d') }}">
                                                <input class="form-input" name="data_fim" type="date" value="{{ optional($periodo->data_fim)->format('Y-m-d') }}">
                                                <label style="display:flex; gap:8px; align-items:center; font-size:13px;"><input type="checkbox" name="activo" value="1" @checked($periodo->activo)> Activo</label>
                                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                                    <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                                </div>
                                            </form>
                                            <form method="POST" action="{{ route('anos-lectivos.periodos.destroy', [$anoLectivo, $periodo]) }}" style="margin-top:8px;" onsubmit="return confirm('Remover este período?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-secondary btn-sm">Remover</button>
                                            </form>
                                        </details>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ auth()->user()?->hasAnyRole(['administrador','secretaria']) ? 6 : 5 }}" style="padding:16px 12px; color:var(--texto-suave);">Nenhum período registado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
        <div class="card">
            <div class="card-body">
                <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Adicionar período</h3>
                <form method="POST" action="{{ route('anos-lectivos.periodos.store', $anoLectivo) }}" style="display:grid; gap:14px; max-width:720px;">
                    @csrf
                    <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                        <div>
                            <label class="form-label" for="periodo_nome">Nome *</label>
                            <input class="form-input" id="periodo_nome" name="nome" value="{{ old('nome') }}" placeholder="Ex.: 1º Semestre" required>
                            @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="periodo_ordem">Ordem</label>
                            <input class="form-input" id="periodo_ordem" name="ordem" type="number" min="1" max="20" value="{{ old('ordem', 1) }}">
                        </div>
                        <div>
                            <label class="form-label" for="periodo_inicio">Data de início</label>
                            <input class="form-input" id="periodo_inicio" name="data_inicio" type="date" value="{{ old('data_inicio') }}">
                        </div>
                        <div>
                            <label class="form-label" for="periodo_fim">Data de fim</label>
                            <input class="form-input" id="periodo_fim" name="data_fim" type="date" value="{{ old('data_fim') }}">
                            @error('data_fim')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Adicionar período</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-layouts.app>
