<x-layouts.app title="Turma {{ $turma->codigo }}">
    <x-pagina-titulo titulo="Turma {{ $turma->nome }}" subtitulo="Detalhes da turma e atribuições de professores." />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('turmas.index') }}" class="btn btn-secondary">← Voltar</a>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-secondary">Editar</a>
        @endif
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Código</p><p style="margin:4px 0 0; font-weight:700;">{{ $turma->codigo }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Ano lectivo</p><p style="margin:4px 0 0;">{{ $turma->anoLectivo?->nome ?? '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Curso</p><p style="margin:4px 0 0;">{{ $turma->curso?->nome ?? '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Nível/classe</p><p style="margin:4px 0 0;">{{ $turma->nivel?->nome ?? '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Turno</p><p style="margin:4px 0 0;">{{ $turma->turno ?: '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Capacidade</p><p style="margin:4px 0 0;">{{ $turma->capacidade ?: '-' }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p><p style="margin:4px 0 0;">@if($turma->activo)<span class="badge badge-success">Activa</span>@else<span class="badge badge-danger">Inactiva</span>@endif</p></div>
            </div>

            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                <div style="margin-top:16px;">
                    <form method="POST" action="{{ route('turmas.estado', $turma) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-secondary">{{ $turma->activo ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Atribuições (professor / disciplina)</h3>
            <div style="overflow-x:auto;">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:10px 12px;">Disciplina</th>
                            <th style="text-align:left; padding:10px 12px;">Professor</th>
                            <th style="text-align:left; padding:10px 12px;">Estado</th>
                            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                <th style="text-align:left; padding:10px 12px;">Acções</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($turma->atribuicoes as $atr)
                            <tr>
                                <td style="padding:10px 12px;">{{ $atr->disciplina?->nome ?? '-' }}</td>
                                <td style="padding:10px 12px;">{{ $atr->docente?->nome ?? $atr->docente?->name ?? '-' }} <span style="color:var(--texto-suave); font-size:12px;">({{ $atr->docente?->utilizador ?? '-' }})</span></td>
                                <td style="padding:10px 12px;">@if($atr->activo)<span class="badge badge-success">Activa</span>@else<span class="badge badge-danger">Inactiva</span>@endif</td>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <td style="padding:10px 12px;">
                                        <form method="POST" action="{{ route('turmas.atribuicoes.destroy', [$turma, $atr]) }}" onsubmit="return confirm('Remover esta atribuição?');" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-secondary btn-sm">Remover</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ auth()->user()?->hasAnyRole(['administrador','secretaria']) ? 4 : 3 }}" style="padding:16px 12px; color:var(--texto-suave);">Nenhuma atribuição registada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
        <div class="card">
            <div class="card-body">
                <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Adicionar atribuição</h3>
                <form method="POST" action="{{ route('turmas.atribuicoes.store', $turma) }}" style="display:grid; gap:14px; max-width:760px;">
                    @csrf
                    <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
                        <div>
                            <label class="form-label" for="disciplina_id">Disciplina *</label>
                            <select class="form-input" id="disciplina_id" name="disciplina_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($disciplinas as $d)
                                    <option value="{{ $d->id }}" @selected(old('disciplina_id') == $d->id)>{{ $d->nome }}{{ $d->codigo ? ' ('.$d->codigo.')' : '' }}</option>
                                @endforeach
                            </select>
                            @error('disciplina_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="user_id">Professor *</label>
                            <select class="form-input" id="user_id" name="user_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($docentes as $doc)
                                    <option value="{{ $doc->id }}" @selected(old('user_id') == $doc->id)>{{ $doc->nome ?? $doc->name }} ({{ $doc->utilizador }})</option>
                                @endforeach
                            </select>
                            @error('user_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    @if($docentes->isEmpty())
                        <p style="margin:0; color:var(--texto-suave); font-size:13px;">Não há utilizadores com perfil Professor activos.</p>
                    @endif
                    <div>
                        <button type="submit" class="btn btn-primary">Adicionar atribuição</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-layouts.app>
