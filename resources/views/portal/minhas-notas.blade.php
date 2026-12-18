<x-layouts.app title="Notas de Frequência">
    <x-pagina-titulo titulo="Notas de Frequência" subtitulo="Consulta das suas notas por disciplina e semestre." />

    @forelse($gruposNotas as $grupo)
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body card-body--tabela">
                <div style="padding:12px 16px; border-bottom:1px solid var(--borda);">
                    <h3 style="margin:0; font-size:15px; color:var(--texto);">{{ $grupo['label'] }}</h3>
                </div>
                <table class="tabela">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:10px 12px;">Disciplina</th>
                            <th style="text-align:left; padding:10px 12px;">Nível</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Teste 1</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Teste 2</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Teste 3</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Trab 1</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Trab 2</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Trab 3</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Média</th>
                            <th style="text-align:center; padding:10px 12px; white-space:nowrap;">Exame</th>
                            <th style="text-align:left; padding:10px 12px;">Classificação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grupo['disciplinas'] as $disciplina)
                            <tr>
                                <td style="padding:10px 12px; font-weight:600;">{{ $disciplina['nome'] }}</td>
                                <td style="padding:10px 12px;">{{ $disciplina['nivel'] }}</td>
                                @foreach($slots as $slotKey => $slotLabel)
                                    @php $valor = $disciplina['notas'][$slotKey]; @endphp
                                    <td style="padding:10px 12px; text-align:center;">
                                        @if($valor !== null)
                                            {{ fmod((float) $valor, 1.0) == 0.0 ? number_format((float) $valor, 0, ',', '.') : rtrim(rtrim(number_format((float) $valor, 2, ',', '.'), '0'), ',') }}
                                        @endif
                                    </td>
                                @endforeach
                                <td style="padding:10px 12px; text-align:center; font-weight:600;">
                                    @if($disciplina['media'] !== null)
                                        {{ fmod((float) $disciplina['media'], 1.0) == 0.0 ? number_format((float) $disciplina['media'], 0, ',', '.') : rtrim(rtrim(number_format((float) $disciplina['media'], 2, ',', '.'), '0'), ',') }}
                                    @endif
                                </td>
                                <td style="padding:10px 12px; text-align:center;">
                                    @if($disciplina['media'] !== null && $disciplina['media'] < 10 && $disciplina['exame'] !== null)
                                        {{ fmod((float) $disciplina['exame'], 1.0) == 0.0 ? number_format((float) $disciplina['exame'], 0, ',', '.') : rtrim(rtrim(number_format((float) $disciplina['exame'], 2, ',', '.'), '0'), ',') }}
                                    @endif
                                </td>
                                <td style="padding:10px 12px;">
                                    @if($disciplina['classificacao'] === 'Admitido')
                                        <span class="badge badge-info">Admitido</span>
                                    @elseif($disciplina['classificacao'] === 'Excluído')
                                        <span class="badge badge-danger">Excluído</span>
                                    @else
                                        <span style="color:var(--texto-suave);">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body">
                <p style="margin:0; color:var(--texto-suave);">Ainda não há notas lançadas.</p>
            </div>
        </div>
    @endforelse
</x-layouts.app>
