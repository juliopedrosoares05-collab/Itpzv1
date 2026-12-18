<x-layouts.app :title="$titulo">
    <x-pagina-titulo :titulo="$titulo" subtitulo="Esta funcionalidade estará disponível em breve." />

    <div class="card">
        <div class="card-body">
            <p style="margin:0; color:var(--texto-suave);">A secção <strong style="color:var(--texto);">{{ $titulo }}</strong> ainda não está disponível. Será activada numa próxima actualização.</p>
        </div>
    </div>
</x-layouts.app>
