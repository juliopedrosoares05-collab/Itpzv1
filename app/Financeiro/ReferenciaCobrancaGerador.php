<?php

namespace App\Financeiro;

use App\Models\Cobranca;
use Illuminate\Support\Facades\DB;

class ReferenciaCobrancaGerador
{
    public function gerar(): string
    {
        return DB::transaction(function () {
            $ano = now()->format('Y');
            $prefixo = 'REF-' . $ano . '-';

            $ultimo = Cobranca::query()
                ->where('referencia', 'like', $prefixo . '%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('referencia');

            $sequencia = 1;
            if ($ultimo) {
                $partes = explode('-', $ultimo);
                $sequencia = ((int) end($partes)) + 1;
            }

            return $prefixo . str_pad((string) $sequencia, 6, '0', STR_PAD_LEFT);
        });
    }
}
