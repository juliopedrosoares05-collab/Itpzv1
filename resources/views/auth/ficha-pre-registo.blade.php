@php
    $pag = config('instituto.pre_inscricao_pagamento', []);
@endphp

<x-ficha-pagamento
    titulo="Guião de Pré-Inscrição"
    registro="{{ $preRegisto->codigo_protocolo }}"
    pagamento-titulo="Detalhes para pagamento de pré-inscrição"
    :pag="$pag"
    :download-url="$downloadUrl ?? null"
>
    <div class="ficha-secao-titulo">Dados do Estudante:</div>
    <table class="ficha-tabela ficha-tabela-dados">
        <tbody>
            <tr>
                <th style="width:22%;">Estudante</th>
                <td colspan="3">{{ $preRegisto->nome_completo }}</td>
            </tr>
            <tr>
                <th>Curso</th>
                <td colspan="3">{{ $preRegisto->curso?->nome ?: '-' }}</td>
            </tr>
            <tr>
                <th style="width:22%;">Delegação</th>
                <td style="width:28%;">{{ $preRegisto->centro ?: config('instituto.localidade', 'Mocuba') }}</td>
                <th style="width:18%;">Código</th>
                <td style="width:32%;">A atribuir após confirmação</td>
            </tr>
            <tr>
                <th>Regime</th>
                <td>{{ $preRegisto->regime ?: '-' }}</td>
                <th>Centro</th>
                <td>{{ $preRegisto->centro ?: config('instituto.localidade', 'Mocuba') }}</td>
            </tr>
        </tbody>
    </table>
</x-ficha-pagamento>
