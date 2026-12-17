<x-layouts.app title="Anos lectivos">
    <x-pagina-titulo titulo="Anos lectivos" subtitulo="Gestão dos anos lectivos e períodos académicos." />

    <div class="pagina-acoes" style="justify-content:space-between;">
        <span class="matriz-resumo">Total: {{ $anos->total() }}</span>
        @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
            <a href="{{ route('anos-lectivos.create') }}" class="btn btn-primary">Novo ano lectivo</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                        <th style="text-align:left; padding:10px 12px;">Início</th>
                        <th style="text-align:left; padding:10px 12px;">Fim</th>
                        <th style="text-align:left; padding:10px 12px;">Períodos</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anos as $ano)
                        <tr>
                            <td style="padding:10px 12px; font-weight:600;">
                                {{ $ano->nome }}
                                @if($ano->actual)
                                    <span class="badge badge-info" style="margin-left:6px;">Actual</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px;">{{ optional($ano->data_inicio)->format('d/m/Y') ?: '-' }}</td>
                            <td style="padding:10px 12px;">{{ optional($ano->data_fim)->format('d/m/Y') ?: '-' }}</td>
                            <td style="padding:10px 12px;">{{ $ano->periodos_count }}</td>
                            <td style="padding:10px 12px;">
                                @if($ano->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px; white-space:nowrap;">
                                <a href="{{ route('anos-lectivos.show', $ano) }}" class="btn btn-secondary btn-sm">Ver</a>
                                @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                                    <a href="{{ route('anos-lectivos.edit', $ano) }}" class="btn btn-secondary btn-sm">Editar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="padding:16px 12px; color:var(--texto-suave);">Nenhum ano lectivo registado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($anos->hasPages())
            <div class="card-footer">{{ $anos->links() }}</div>
        @endif
    </div>
</x-layouts.app>
