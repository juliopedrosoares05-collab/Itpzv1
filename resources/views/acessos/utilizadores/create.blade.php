<x-layouts.app title="Novo utilizador">
    <x-pagina-titulo titulo="Novo utilizador" subtitulo="Crie uma conta interna com senha temporária e perfil de acesso." />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('acessos.utilizadores.store') }}">
                @csrf
                @include('acessos.utilizadores._form')

                <div style="display:flex; gap:10px; margin-top:18px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Guardar utilizador</button>
                    <a href="{{ route('acessos.utilizadores.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
