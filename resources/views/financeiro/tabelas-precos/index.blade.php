<x-layouts.app title="Tabela de preços">
    <x-pagina-titulo titulo="Tabela de preços" subtitulo="Definir valores dos emolumentos (MZN)." />
    <div class="pagina-acoes" style="justify-content:flex-end;">
        <a href="{{ route('financeiro.tabelas-precos.create') }}" class="btn btn-primary">Novo preço</a>
    </div>
    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">Emolumento</th>
                <th style="text-align:left; padding:10px 12px;">Curso</th>
                <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                <th style="text-align:left; padding:10px 12px;">Valor</th>
                <th style="text-align:left; padding:10px 12px;">Estado</th>
                <th style="text-align:left; padding:10px 12px;">Acções</th>
            </tr></thead>
            <tbody>
                @forelse($precos as $preco)
                    <tr>
                        <td style="padding:10px 12px; font-weight:600;">{{ $preco->tipoEmolumento?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $preco->curso?->nome ?? 'Todos' }}</td>
                        <td style="padding:10px 12px;">{{ $preco->anoLectivo?->nome ?? 'Todos' }}</td>
                        <td style="padding:10px 12px;">{{ $preco->valorFormatado() }}</td>
                        <td style="padding:10px 12px;">@if($preco->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif</td>
                        <td style="padding:10px 12px;"><a href="{{ route('financeiro.tabelas-precos.edit', $preco) }}" class="btn btn-secondary btn-sm">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Nenhum preço registado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($precos->hasPages())<div class="card-footer">{{ $precos->links() }}</div>@endif
    </div>
</x-layouts.app>
