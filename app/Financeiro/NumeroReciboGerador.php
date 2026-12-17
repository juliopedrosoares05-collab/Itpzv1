<?php

namespace App\Financeiro;

use App\Models\Recibo;
use Illuminate\Support\Facades\DB;

class NumeroReciboGerador
{
    public function gerar(): string
    {
        return DB::transaction(function () {
            $ano = now()->format('Y');
            $prefixo = 'REC-' . $ano . '-';

            $ultimo = Recibo::query()
                ->where('numero_recibo', 'like', $prefixo . '%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('numero_recibo');

            $sequencia = 1;
            if ($ultimo) {
                $partes = explode('-', $ultimo);
                $sequencia = ((int) end($partes)) + 1;
            }

            return $prefixo . str_pad((string) $sequencia, 6, '0', STR_PAD_LEFT);
        });
    }
}
