<x-layouts.app title="Utilizadores internos">
    <x-pagina-titulo titulo="Utilizadores internos" subtitulo="Contas de Administração, Direção, Secretaria, Tesouraria e Professores." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('acessos.utilizadores.index') }}" class="filtros">
                <div class="filtros-campo">
                    <label class="form-label" for="q">Pesquisar</label>
                    <input class="form-input" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome, utilizador ou email">
                </div>
                <div class="filtros-campo">
                    <label class="form-label" for="perfil">Perfil</label>
                    <select class="form-input" id="perfil" name="perfil">
                        <option value="">Todos</option>
                        @foreach($perfis as $item)
                            <option value="{{ $item['name'] }}" @selected($perfil === $item['name'])>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtros-acoes">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('acessos.utilizadores.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: {{ $utilizadores->total() }}</span>
        <a href="{{ route('acessos.utilizadores.create') }}" class="btn btn-primary">Novo utilizador</a>
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Nome</th>
                        <th style="text-align:left; padding:10px 12px;">Utilizador</th>
                        <th style="text-align:left; padding:10px 12px;">Perfil</th>
                        <th style="text-align:left; padding:10px 12px;">Contacto</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utilizadores as $utilizador)
                        <tr>
                            <td style="padding:10px 12px;">
                                <div style="font-weight:600;">{{ $utilizador->nome }}</div>
                                @if($utilizador->deve_alterar_senha)
                                    <div style="color:var(--aviso-t); font-size:12px;">Senha temporária por alterar</div>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">{{ $utilizador->utilizador }}</td>
                            <td style="padding:10px 12px;">{{ $utilizador->perfilLabel() }}</td>
                            <td style="padding:10px 12px;">
                                <div>{{ $utilizador->telefone ?: '—' }}</div>
                                <div style="color:var(--texto-suave); font-size:12px;">{{ $utilizador->email ?: 'Sem email' }}</div>
                            </td>
                            <td style="padding:10px 12px;">
                                @if($utilizador->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <a href="{{ route('acessos.utilizadores.edit', $utilizador) }}" class="btn btn-secondary btn-sm">Editar</a>

                                    <form method="POST" action="{{ route('acessos.utilizadores.repor-senha', $utilizador) }}" style="margin:0;" onsubmit="return confirm('Repor a senha deste utilizador? Será gerada uma senha temporária.');">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm">Repor senha</button>
                                    </form>

                                    @if(! $utilizadorActual?->is($utilizador))
                                        <form method="POST" action="{{ route('acessos.utilizadores.estado', $utilizador) }}" style="margin:0;" onsubmit="return confirm('{{ $utilizador->activo ? 'Desactivar' : 'Activar' }} este utilizador?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn {{ $utilizador->activo ? 'btn-danger' : 'btn-success' }} btn-sm">
                                                {{ $utilizador->activo ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge badge-neutral">A sua conta</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Nenhum utilizador interno encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($utilizadores->hasPages())
            <div class="card-footer">{{ $utilizadores->links() }}</div>
        @endif
    </div>
</x-layouts.app>
