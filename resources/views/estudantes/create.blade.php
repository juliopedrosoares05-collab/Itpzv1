<x-layouts.app title="Registar estudante">
    <x-pagina-titulo titulo="Registar estudante" subtitulo="O número de estudante será gerado automaticamente pelo curso e ano de ingresso." />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('estudantes.store') }}">
                @csrf
                @include('estudantes._form')

                <div style="display:flex; gap:10px; margin-top:18px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Guardar estudante</button>
                    <a href="{{ route('estudantes.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
