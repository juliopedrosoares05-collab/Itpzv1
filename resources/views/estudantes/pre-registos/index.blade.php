<x-layouts.app title="Pré-registos de estudantes">
    <x-pagina-titulo titulo="Pré-registos de estudantes" subtitulo="Pedidos de inscrição submetidos pelo portal. Confirme para gerar o número de estudante e a conta de acesso." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('pre-registos.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome, protocolo, utilizador ou documento">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="curso_id">Curso</label>
                    <select class="form-input" id="curso_id" name="curso_id">
                        <option value="">Todos</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}" @selected((string)$cursoId === (string)$curso->id)>{{ $curso->codigo }} - {{ $curso->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="estado">Estado</label>
                    <select class="form-input" id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="inscrito_por_cadastrar" @selected($estado==='inscrito_por_cadastrar')>Inscrito por cadastrar</option>
                        <option value="confirmado" @selected($estado==='confirmado')>Confirmado</option>
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('pre-registos.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes">
        <span class="matriz-resumo">Total: {{ $preRegistos->total() }}</span>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Protocolo</th>
                        <th style="text-align:left; padding:10px 12px;">Nome</th>
                        <th style="text-align:left; padding:10px 12px;">Curso</th>
                        <th style="text-align:left; padding:10px 12px;">Utilizador</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Data</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($preRegistos as $pre)
                        <tr>
                            <td style="padding:10px 12px; white-space:nowrap;">{{ $pre->codigo_protocolo }}</td>
                            <td style="padding:10px 12px;">{{ $pre->nome_completo }}</td>
                            <td style="padding:10px 12px;">{{ $pre->curso?->codigo ?? '-' }}</td>
                            <td style="padding:10px 12px;">{{ $pre->utilizador_consulta ?? '-' }}</td>
                            <td style="padding:10px 12px;">
                                @if($pre->estado === 'confirmado')
                                    <span class="badge badge-success">Confirmado</span>
                                @else
                                    <span class="badge badge-warning">Inscrito por cadastrar</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">{{ $pre->created_at?->format('d/m/Y H:i') }}</td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('pre-registos.show', $pre) }}" class="btn btn-secondary btn-sm">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:16px 12px; color:var(--texto-suave);">Nenhum pré-registo encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($preRegistos->hasPages())
            <div class="card-footer">{{ $preRegistos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
