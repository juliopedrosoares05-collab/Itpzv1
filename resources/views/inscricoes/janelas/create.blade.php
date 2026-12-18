<x-layouts.app title="Nova janela de inscrição">
    <x-pagina-titulo titulo="Nova janela de inscrição" subtitulo="Defina quando a pré-inscrição pública fica disponível." />

    <div style="margin-bottom:12px;">
        <a href="{{ route('janelas-inscricao.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('janelas-inscricao.store') }}">
                @include('inscricoes.janelas._form')

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="btn btn-primary">Guardar janela</button>
                    <a href="{{ route('janelas-inscricao.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
