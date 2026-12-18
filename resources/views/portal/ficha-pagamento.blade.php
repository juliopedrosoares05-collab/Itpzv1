@php
    $estudante = $cobranca->estudante;
@endphp

<x-ficha-pagamento
    titulo="Guia de Pagamento"
    registro-rotulo="Referência nº"
    registro="{{ $cobranca->referencia }}"
    pagamento-titulo="Detalhes para pagamento de {{ $pag['referente_a'] }}"
    :pag="$pag"
    :download-url="route('portal.cobrancas.ficha.pdf', $cobranca)"
>
    <div class="ficha-secao-titulo">Dados do Estudante:</div>
    <table class="ficha-tabela ficha-tabela-dados">
        <tbody>
            <tr>
                <th style="width:22%;">Estudante</th>
                <td colspan="3">{{ $estudante?->nome_completo ?: '-' }}</td>
            </tr>
            <tr>
                <th>Número</th>
                <td colspan="3">{{ $estudante?->numero_estudante ?: '-' }}</td>
            </tr>
            <tr>
                <th>Curso</th>
                <td colspan="3">{{ $estudante?->curso?->nome ?: '-' }}</td>
            </tr>
            <tr>
                <th style="width:22%;">Emolumento</th>
                <td style="width:28%;">{{ $cobranca->tipoEmolumento?->nome ?: ($cobranca->descricao ?: '-') }}</td>
                <th style="width:18%;">Período</th>
                <td style="width:32%;">{{ $cobranca->periodo_referencia ?: '-' }}</td>
            </tr>
        </tbody>
    </table>
</x-ficha-pagamento>
