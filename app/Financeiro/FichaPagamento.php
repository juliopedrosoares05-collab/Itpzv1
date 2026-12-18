<?php

namespace App\Financeiro;

use App\Models\Cobranca;

class FichaPagamento
{
    /**
     * @return array<string, string>
     */
    public function paraCobranca(Cobranca $cobranca): array
    {
        $config = config('instituto.pre_inscricao_pagamento', []);

        return [
            'banco' => (string) ($config['banco'] ?? ''),
            'entidade' => (string) ($config['entidade'] ?? ''),
            'referencia' => (string) $cobranca->referencia,
            'montante' => $cobranca->valorFormatado(),
            'montante_extenso' => $cobranca->valorFormatado(),
            'prazo' => $cobranca->data_vencimento?->format('d-m-Y') ?: (string) ($config['prazo'] ?? ''),
            'referente_a' => $this->referenteA($cobranca),
            'instrucoes' => (string) ($config['instrucoes'] ?? ''),
        ];
    }

    private function referenteA(Cobranca $cobranca): string
    {
        $periodo = $cobranca->periodo_referencia;
        if ($periodo && preg_match('/^(\d{4})-(\d{2})$/', $periodo, $partes) === 1) {
            $meses = [
                '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março',
                '04' => 'Abril', '05' => 'Maio', '06' => 'Junho',
                '07' => 'Julho', '08' => 'Agosto', '09' => 'Setembro',
                '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro',
            ];

            return 'Mensalidade de ' . ($meses[$partes[2]] ?? $partes[2]) . ' de ' . $partes[1];
        }

        return $cobranca->tipoEmolumento?->nome ?: ($cobranca->descricao ?: 'Emolumento');
    }
}
