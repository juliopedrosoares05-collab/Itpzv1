<x-layouts.app title="Minhas notas">
    <x-pagina-titulo titulo="Minhas notas" subtitulo="Notas lançadas nas suas avaliações (0–20)." />
    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">Ano lectivo</th>
                <th style="text-align:left; padding:10px 12px;">Turma</th>
                <th style="text-align:left; padding:10px 12px;">Disciplina</th>
                <th style="text-align:left; padding:10px 12px;">Avaliação</th>
                <th style="text-align:left; padding:10px 12px;">Nota</th>
            </tr></thead>
            <tbody>
                @forelse($notas as $nota)
                    <tr>
                        <td style="padding:10px 12px;">{{ $nota->matricula?->anoLectivo?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $nota->avaliacao?->turma?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $nota->avaliacao?->disciplina?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px;">{{ $nota->avaliacao?->nome ?? '-' }}</td>
                        <td style="padding:10px 12px; font-weight:700;">{{ $nota->valor !== null ? number_format((float)$nota->valor, 2, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px 12px; color:var(--texto-suave);">Ainda não há notas lançadas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div></div>
</x-layouts.app>
