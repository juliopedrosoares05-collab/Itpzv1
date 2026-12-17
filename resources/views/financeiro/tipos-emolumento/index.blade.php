<x-layouts.app title="Tipos de emolumento">
    <x-pagina-titulo titulo="Tipos de emolumento" subtitulo="Configurar mensalidades, taxas e outros emolumentos." />
    <div class="pagina-acoes" style="justify-content:flex-end;">
        <a href="{{ route('financeiro.tipos-emolumento.create') }}" class="btn btn-primary">Novo tipo</a>
    </div>
    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">Código</th>
                <th style="text-align:left; padding:10px 12px;">Nome</th>
                <th style="text-align:left; padding:10px 12px;">Auto-serviço aluno</th>
                <th style="text-align:left; padding:10px 12px;">Estado</th>
                <th style="text-align:left; padding:10px 12px;">Acções</th>
            </tr></thead>
            <tbody>
                @forelse($tipos as $tipo)
                    <tr>
                        <td style="padding:10px 12px; font-weight:600;">{{ $tipo->codigo }}</td>
                        <td style="padding:10px 12px;">{{ $tipo->nome }}</td>
                        <td style="padding:10px 12px;">{{ $tipo->permite_auto_servico_aluno ? 'Sim' : 'Não' }}</td>
                        <td style="padding:10px 12px;">@if($tipo->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif</td>
                        <td style="padding:10px 12px;"><a href="{{ route('financeiro.tipos-emolumento.edit', $tipo) }}" class="btn btn-secondary btn-sm">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px 12px; color:var(--texto-suave);">Nenhum tipo registado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tipos->hasPages())<div class="card-footer">{{ $tipos->links() }}</div>@endif
    </div>
</x-layouts.app>
