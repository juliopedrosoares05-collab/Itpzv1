<?php

return [
    'nome' => env('INSTITUTO_NOME', 'Instituto Técnico Profissional da Zambézia'),
    'sigla' => env('INSTITUTO_SIGLA', 'ITPZ'),
    // Caminho relativo a public/ (ex.: images/logo-instituto.jpg). Null usa a sigla.
    'logotipo' => env('INSTITUTO_LOGOTIPO', 'images/logo-instituto.jpg'),
    'aviso_portal' => env(
        'INSTITUTO_AVISO_PORTAL',
        'Já pode consultar as suas mensalidades e gerar referências de pagamento. Clique aqui para começar.'
    ),
    'aviso_portal_link' => env('INSTITUTO_AVISO_PORTAL_LINK', '/financeiro/minhas-cobrancas'),

    // Dados institucionais para documentos/fichas
    'morada' => '1 de Junho, nº S/N',
    'telefone' => '84 217 5086',
    'email' => 'itpz@gmail.com',
    'nuit' => '401074996',
    'alvara' => 'SA401074996/23',
    'localidade' => 'Mocuba',

    // Pagamento de pré-inscrição (ajustar valores reais)
    'pre_inscricao_pagamento' => [
        'banco' => 'BIM',
        'entidade' => '12345',
        'referencia' => 'A indicar pela Tesouraria',
        'montante' => '3.000,00',
        'montante_extenso' => 'Três mil meticais',
        'prazo' => 'A indicar pela Tesouraria',
        'referente_a' => 'Taxa de pré-inscrição',
        'instrucoes' => 'Para proceder ao pagamento desta factura, dirija-se a qualquer Agência BIM, depósito directo no balcão, usando ENTIDADE, REFERÊNCIA e o VALOR exacto constante na sua factura antes da data limite da factura.',
    ],
];
