<x-layouts.app title="Cursos">
    <x-pagina-titulo titulo="Cursos" subtitulo="Gestão dos cursos do instituto." />

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: {{ $cursos->total() }}</span>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('cursos.create') }}" class="btn btn-primary">Novo curso</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Código</th>
                        <th style="text-align:left; padding:10px 12px;">Curso</th>
                        <th style="text-align:left; padding:10px 12px;">Prefixo</th>
                        <th style="text-align:left; padding:10px 12px;">Duração</th>
                        <th style="text-align:left; padding:10px 12px;">Níveis</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cursos as $curso)
                        <tr>
                            <td style="padding:10px 12px; font-weight:600;">{{ $curso->codigo }}</td>
                            <td style="padding:10px 12px;">{{ $curso->nome }}</td>
                            <td style="padding:10px 12px;">{{ $curso->prefixo_matricula }}</td>
                            <td style="padding:10px 12px;">{{ $curso->duracao_anos ? $curso->duracao_anos . ' ano(s)' : '-' }}</td>
                            <td style="padding:10px 12px;">{{ $curso->niveis_count }}</td>
                            <td style="padding:10px 12px;">
                                @if($curso->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('cursos.show', $curso) }}" class="btn btn-secondary btn-sm">Ver</a>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <a href="{{ route('cursos.edit', $curso) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="padding:16px 12px; color:var(--texto-suave);">Nenhum curso registado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($cursos->hasPages())
            <div class="card-footer">{{ $cursos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
