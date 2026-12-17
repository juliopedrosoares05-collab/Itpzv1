<x-layouts.app title="Editar utilizador">
    <x-pagina-titulo titulo="Editar utilizador" subtitulo="Actualize os dados de acesso. O histórico é mantido na auditoria." />

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <span style="color:var(--texto-suave); font-size:14px;">Estado actual:</span>
            @if($user->activo)
                <span class="badge badge-success">Activo</span>
            @else
                <span class="badge badge-danger">Inactivo</span>
            @endif
            @if($user->deve_alterar_senha)
                <span class="badge badge-warning">Senha temporária por alterar</span>
            @endif
            <span style="color:var(--texto-suave); font-size:14px;">Último acesso: {{ $user->ultimo_acesso_em?->format('d/m/Y H:i') ?? 'nunca' }}</span>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('acessos.utilizadores.update', $user) }}">
                @csrf
                @method('PUT')
                @include('acessos.utilizadores._form')

                <div style="display:flex; gap:10px; margin-top:18px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('acessos.utilizadores.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>

            <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--borda); display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <form method="POST" action="{{ route('acessos.utilizadores.repor-senha', $user) }}" style="margin:0;" onsubmit="return confirm('Repor a senha deste utilizador? Será gerada uma senha temporária.');">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Repor senha</button>
                </form>

                @if(! auth()->user()?->is($user))
                    <form method="POST" action="{{ route('acessos.utilizadores.estado', $user) }}" style="margin:0;" onsubmit="return confirm('{{ $user->activo ? 'Desactivar' : 'Activar' }} este utilizador?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn {{ $user->activo ? 'btn-danger' : 'btn-success' }}">{{ $user->activo ? 'Desactivar conta' : 'Activar conta' }}</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
