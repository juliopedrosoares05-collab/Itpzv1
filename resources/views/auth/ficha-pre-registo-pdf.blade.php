<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Guião de Pré-Inscrição - {{ $preRegisto->codigo_protocolo }}</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color: rgb(15,31,26); font-size: 11px; margin: 0; padding: 0; }
        .topo { width: 100%; border-bottom: 1px solid rgb(207,224,216); padding-bottom: 10px; margin-bottom: 10px; }
        .topo td { vertical-align: top; }
        .logo { width: 62px; height: 62px; }
        .inst-nome { font-size: 15px; font-weight: bold; margin: 0; line-height: 1.2; }
        .inst-sub { font-size: 15px; font-weight: bold; margin: 2px 0 0 0; line-height: 1.2; }
        .inst-dir { font-size: 10px; line-height: 1.5; text-align: left; }
        .titulo { text-align: center; margin: 14px 0 10px 0; font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .secao { margin: 10px 0 6px 0; font-size: 11px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid rgb(207,224,216); padding: 6px 7px; font-size: 10.5px; }
        th { background: rgb(246,250,248); font-weight: bold; text-align: left; }
        .center { text-align: center; }
        .right { text-align: right; }
        .no-border td { border: none; padding: 2px 0; }
        .muted { color: rgb(62,92,82); }
        .mt { margin-top: 10px; }
        .extenso { margin: 8px 0 4px 0; font-size: 10.5px; }
        .notas { margin-top: 14px; font-size: 9.5px; line-height: 1.6; }
        .notas p { margin: 0 0 6px 0; }
        .nb p { margin: 0 0 3px 0; }
    </style>
</head>
<body>
    @php $pag = config('instituto.pre_inscricao_pagamento', []); @endphp

    <table class="topo no-border">
        <tr>
            <td style="width:75px;">
                @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                    <img src="{{ public_path(config('instituto.logotipo')) }}" class="logo" alt="Logótipo">
                @endif
            </td>
            <td>
                <p class="inst-nome">Instituto Técnico Profissional da</p>
                <p class="inst-sub">Zambézia - {{ config('instituto.localidade', 'Mocuba') }}</p>
            </td>
            <td style="width:260px;" class="inst-dir">
                Rua/Av.: {{ config('instituto.morada') }}<br>
                Contacto: {{ config('instituto.telefone') }}<br>
                E-mail: {{ config('instituto.email') }}<br>
                NUIT: {{ config('instituto.nuit') }}&nbsp;&nbsp;ALVARÁ: {{ config('instituto.alvara') }}
            </td>
        </tr>
    </table>

    <div class="titulo">Guião de Pré-Inscrição</div>

    <table class="mt">
        <tbody>
            <tr>
                <th style="width:22%;">Registo nº</th>
                <td style="width:28%;">{{ $preRegisto->codigo_protocolo }}</td>
                <th style="width:18%;">Emitido em</th>
                <td style="width:32%;">{{ now()->format('d-m-Y H:i:s') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="secao">Dados do Estudante:</div>
    <table>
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

    <div class="secao" style="margin-top:14px; text-transform:uppercase;">Detalhes para pagamento de pré-inscrição</div>
    <table>
        <thead>
            <tr>
                <th class="center">Entidade</th>
                <th class="center">Referência</th>
                <th class="center">Montante</th>
                <th class="center">Prazo Pagto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">{{ $pag['entidade'] ?? '' }}</td>
                <td class="center">{{ $pag['referencia'] ?? '' }}</td>
                <td class="center"><strong>{{ $pag['montante'] ?? '' }}</strong></td>
                <td class="center">{{ $pag['prazo'] ?? '' }}</td>
            </tr>
        </tbody>
    </table>

    <p class="extenso">Extenso, são: {{ $pag['montante_extenso'] ?? '' }}</p>

    <table>
        <thead>
            <tr>
                <th class="center" style="width:70px;">Ordem</th>
                <th>Referente a:</th>
                <th class="right" style="width:140px;">Montante</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">1</td>
                <td>{{ $pag['referente_a'] ?? 'Taxa de pré-inscrição' }}</td>
                <td class="right">{{ $pag['montante'] ?? '' }}</td>
            </tr>
            <tr>
                <td class="center">2</td>
                <td>Desconto Processado pelo aluno</td>
                <td class="right">0,00</td>
            </tr>
            <tr>
                <td colspan="2" class="right"><strong>Total ...................</strong></td>
                <td class="right"><strong>{{ $pag['montante'] ?? '' }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="notas">
        <p><strong>Procedimentos para pagamento</strong></p>
        <p>{{ $pag['instrucoes'] ?? 'Para proceder ao pagamento desta factura, dirija-se a qualquer Agência BIM, depósito directo no balcão, usando ENTIDADE, REFERÊNCIA e o VALOR exacto constante na sua factura antes da data limite da factura.' }}</p>
        <p>Para confirmação do valor, consulte a lista de pagamentos no itpz.sigi.ac.mz 24h úteis após o pagamento da factura.</p>

        <div class="nb" style="margin-top:8px;">
            <p><strong>NB:</strong></p>
            <p>1) SÓ SERÃO ACEITES PAGAMENTOS FEITOS NO BANCO INDICADO ACIMA E USANDO O PAGAMENTO DE SERVIÇOS!</p>
            <p>2) PAGAMENTOS FEITOS APÓS A DATA LIMITE INDICADA NESTA FACTURA NÃO SERÃO REEMBOLSADOS!</p>
            <p>3) CASO A DATA DA FACTURA TENHA EXPIRADO, SOLICITE NOVA FACTURA E DESCARTE ESTA!</p>
        </div>
    </div>
</body>
</html>
