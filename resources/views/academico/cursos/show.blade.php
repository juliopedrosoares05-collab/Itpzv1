<x-layouts.app title="Curso {{ $curso->codigo }}">
    <x-pagina-titulo titulo="{{ $curso->nome }}" subtitulo="Detalhes do curso e níveis/classes." />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('cursos.index') }}" class="btn btn-secondary">← Voltar</a>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('cursos.edit', $curso) }}" class="btn btn-secondary">Editar</a>
            <a href="{{ route('cursos.plano-curricular.show', $curso) }}" class="btn btn-primary">Plano curricular</a>
        @endif
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Código</p><p style="margin:4px 0 0; font-weight:700;">{{ $curso->codigo }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Prefixo matrícula</p><p style="margin:4px 0 0;">{{ $curso->prefixo_matricula }}</p></div>
                <div><p style="margin:0; color:var(--texto-suave); font-size:13px;">Duração</p><p style="margin:4px 0 0;">{{ $curso->duracao_anos ? $curso->duracao_anos . ' ano(s)' : '-' }}</p></div>
                <div>
                    <p style="margin:0; color:var(--texto-suave); font-size:13px;">Estado</p>
                    <p style="margin:4px 0 0;">@if($curso->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif</p>
                </div>
            </div>
            @if($curso->descricao)
                <p style="margin:14px 0 0; color:var(--texto-suave); font-size:14px;">{{ $curso->descricao }}</p>
            @endif

            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                <div style="margin-top:16px;">
                    <form method="POST" action="{{ route('cursos.estado', $curso) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-secondary">{{ $curso->activo ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Níveis / classes</h3>

            <div style="overflow-x:auto;">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:10px 12px;">Ordem</th>
                            <th style="text-align:left; padding:10px 12px;">Nome</th>
                            <th style="text-align:left; padding:10px 12px;">Estado</th>
                            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                <th style="text-align:left; padding:10px 12px;">Acções</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($curso->niveis as $nivel)
                            <tr>
                                <td style="padding:10px 12px;">{{ $nivel->ordem }}</td>
                                <td style="padding:10px 12px;">{{ $nivel->nome }}</td>
                                <td style="padding:10px 12px;">
                                    @if($nivel->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif
                                </td>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <td style="padding:10px 12px;">
                                        <details>
                                            <summary class="btn btn-secondary btn-sm" style="cursor:pointer; display:inline-flex;">Editar</summary>
                                            <form method="POST" action="{{ route('cursos.niveis.update', [$curso, $nivel]) }}" style="margin-top:10px; display:grid; gap:8px; min-width:240px;">
                                                @csrf @method('PUT')
                                                <input class="form-input" name="nome" value="{{ $nivel->nome }}" required placeholder="Nome">
                                                <input class="form-input" name="ordem" type="number" min="1" max="20" value="{{ $nivel->ordem }}" placeholder="Ordem">
                                                <label style="display:flex; gap:8px; align-items:center; font-size:13px;"><input type="checkbox" name="activo" value="1" @checked($nivel->activo)> Activo</label>
                                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                                    <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                                </div>
                                            </form>
                                            <form method="POST" action="{{ route('cursos.niveis.destroy', [$curso, $nivel]) }}" style="margin-top:8px;" onsubmit="return confirm('Remover este nível?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-secondary btn-sm">Remover</button>
                                            </form>
                                        </details>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ auth()->user()?->hasAnyRole(['administrador','secretaria']) ? 4 : 3 }}" style="padding:16px 12px; color:var(--texto-suave);">Nenhum nível/classe registado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
        <div class="card">
            <div class="card-body">
                <h3 style="margin:0 0 12px; font-size:16px; color:var(--texto);">Adicionar nível/classe</h3>
                <form method="POST" action="{{ route('cursos.niveis.store', $curso) }}" style="display:grid; gap:14px; max-width:620px;">
                    @csrf
                    <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
                        <div>
                            <label class="form-label" for="nivel_nome">Nome *</label>
                            <input class="form-input" id="nivel_nome" name="nome" value="{{ old('nome') }}" placeholder="Ex.: 1º Ano" required>
                            @error('nome')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="nivel_ordem">Ordem</label>
                            <input class="form-input" id="nivel_ordem" name="ordem" type="number" min="1" max="20" value="{{ old('ordem', 1) }}">
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Adicionar nível</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-layouts.app>
