<x-layouts.app title="Plano curricular - {{ $curso->codigo }}">
    <x-pagina-titulo titulo="Plano curricular" subtitulo="{{ $curso->nome }}" />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('cursos.show', $curso) }}" class="btn btn-secondary">← Voltar ao curso</a>
        <a href="{{ route('disciplinas.index') }}" class="btn btn-secondary">Disciplinas</a>
    </div>

    @if($niveis->isEmpty())
        <div class="card">
            <div class="card-body">
                <p style="margin:0; color:var(--texto-suave);">Este curso ainda não tem níveis/classes. Adicione níveis no curso antes de montar o plano curricular.</p>
                <div style="margin-top:12px;"><a href="{{ route('cursos.show', $curso) }}" class="btn btn-primary">Ir para o curso</a></div>
            </div>
        </div>
    @else
        @foreach($niveis as $nivel)
            @php($lista = $itens->get($nivel->id, collect()))
            <div class="card" style="margin-bottom:16px;">
                <div class="card-body">
                    <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">{{ $nivel->nome }}</h3>
                    <div style="overflow-x:auto;">
                        <table class="tabela">
                            <thead>
                                <tr>
                                    <th style="text-align:left; padding:10px 12px;">Ordem</th>
                                    <th style="text-align:left; padding:10px 12px;">Disciplina</th>
                                    <th style="text-align:left; padding:10px 12px;">Período (ref.)</th>
                                    <th style="text-align:left; padding:10px 12px;">Estado</th>
                                    <th style="text-align:left; padding:10px 12px;">Acções</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lista as $item)
                                    <tr>
                                        <td style="padding:10px 12px;">{{ $item->ordem }}</td>
                                        <td style="padding:10px 12px;">{{ $item->disciplina?->nome ?? '-' }} @if($item->disciplina?->codigo)<span style="color:var(--texto-suave); font-size:12px;">({{ $item->disciplina->codigo }})</span>@endif</td>
                                        <td style="padding:10px 12px;">
                                            @if($item->periodoAcademico)
                                                {{ $item->periodoAcademico->nome }} <span style="color:var(--texto-suave); font-size:12px;">({{ $item->periodoAcademico->anoLectivo?->nome }})</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="padding:10px 12px;">@if($item->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif</td>
                                        <td style="padding:10px 12px;">
                                            <details>
                                                <summary class="btn btn-secondary btn-sm" style="cursor:pointer; display:inline-flex;">Editar</summary>
                                                <form method="POST" action="{{ route('cursos.plano-curricular.update', [$curso, $item]) }}" style="margin-top:10px; display:grid; gap:8px; min-width:260px;">
                                                    @csrf @method('PUT')
                                                    <label class="form-label">Nível</label>
                                                    <select class="form-input" name="nivel_academico_id" required>
                                                        @foreach($niveis as $n)
                                                            <option value="{{ $n->id }}" @selected($item->nivel_academico_id === $n->id)>{{ $n->nome }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label class="form-label">Período (ref.)</label>
                                                    <select class="form-input" name="periodo_academico_id">
                                                        <option value="">-</option>
                                                        @foreach($periodos as $p)
                                                            <option value="{{ $p->id }}" @selected($item->periodo_academico_id === $p->id)>{{ $p->anoLectivo?->nome }} - {{ $p->nome }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label class="form-label">Ordem</label>
                                                    <input class="form-input" name="ordem" type="number" min="1" max="50" value="{{ $item->ordem }}">
                                                    <label style="display:flex; gap:8px; align-items:center; font-size:13px;"><input type="checkbox" name="activo" value="1" @checked($item->activo)> Activo</label>
                                                    <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                                </form>
                                                <form method="POST" action="{{ route('cursos.plano-curricular.destroy', [$curso, $item]) }}" style="margin-top:8px;" onsubmit="return confirm('Remover esta disciplina do plano curricular?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-secondary btn-sm">Remover</button>
                                                </form>
                                            </details>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" style="padding:14px 12px; color:var(--texto-suave);">Sem disciplinas neste nível.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="card">
            <div class="card-body">
                <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Adicionar disciplina ao plano</h3>
                <form method="POST" action="{{ route('cursos.plano-curricular.store', $curso) }}" style="display:grid; gap:14px; max-width:860px;">
                    @csrf
                    <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                        <div>
                            <label class="form-label" for="nivel_academico_id">Nível/classe *</label>
                            <select class="form-input" id="nivel_academico_id" name="nivel_academico_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($niveis as $n)
                                    <option value="{{ $n->id }}" @selected(old('nivel_academico_id') == $n->id)>{{ $n->nome }}</option>
                                @endforeach
                            </select>
                            @error('nivel_academico_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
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
                            <label class="form-label" for="periodo_academico_id">Período (referência)</label>
                            <select class="form-input" id="periodo_academico_id" name="periodo_academico_id">
                                <option value="">-</option>
                                @foreach($periodos as $p)
                                    <option value="{{ $p->id }}" @selected(old('periodo_academico_id') == $p->id)>{{ $p->anoLectivo?->nome }} - {{ $p->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="ordem">Ordem</label>
                            <input class="form-input" id="ordem" name="ordem" type="number" min="1" max="50" value="{{ old('ordem', 1) }}">
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Adicionar ao plano</button>
                    </div>
                </form>
                @if($disciplinas->isEmpty())
                    <p style="margin:12px 0 0; color:var(--texto-suave); font-size:13px;">Ainda não há disciplinas activas. <a href="{{ route('disciplinas.create') }}">Criar disciplina</a>.</p>
                @endif
            </div>
        </div>
    @endif
</x-layouts.app>
