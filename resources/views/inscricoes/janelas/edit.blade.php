<x-layouts.app title="Editar janela de inscrição">
    <x-pagina-titulo titulo="Editar janela de inscrição" subtitulo="Actualize as datas ou o estado da janela." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('janelas-inscricao.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('janelas-inscricao.update', $janela) }}">
                @method('PUT')
                @include('inscricoes.janelas._form')

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="btn btn-primary">Actualizar janela</button>
                    <a href="{{ route('janelas-inscricao.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
