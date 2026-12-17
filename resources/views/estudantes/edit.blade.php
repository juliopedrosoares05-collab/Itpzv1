<x-layouts.app title="Editar estudante">
    <x-pagina-titulo titulo="Editar estudante" subtitulo="Actualize os dados do estudante." />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('estudantes.update', $estudante) }}">
                @csrf
                @method('PUT')
                @include('estudantes._form')

                <div style="display:flex; gap:10px; margin-top:18px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('estudantes.show', $estudante) }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
