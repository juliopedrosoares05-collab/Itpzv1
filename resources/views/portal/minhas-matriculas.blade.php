<x-layouts.app title="Minha matrícula">
    <x-pagina-titulo titulo="Minha matrícula" subtitulo="As suas matrículas registadas." />
    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">Nº matrícula</th>
                <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                <th style="text-align:left; padding:10px 12px;">Curso / Nível</th>
                <th style="text-align:left; padding:10px 12px;">Turma</th>
                <th style="text-align:left; padding:10px 12px;">Estado</th>
            </tr></thead>
            <tbody>
                @forelse($matriculas as $m)
                    <tr>
                        <td style="padding:10px 12px; font-weight:600;">{{ $m->numero_matricula }}</td>
                        <td style="padding:10px 12px;">{{ $m->anoLectivo?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $m->curso?->nome ?? '-' }} / {{ $m->nivel?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $m->turma?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">
                            @if($m->estado === 'matriculado')<span class="badge badge-success">Matriculado</span>
                            @elseif($m->estado === 'concluida')<span class="badge badge-info">Concluída</span>
                            @else<span class="badge badge-danger">Anulada</span>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px 12px; color:var(--texto-suave);">Ainda não tem matrícula registada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div></div>
</x-layouts.app>
