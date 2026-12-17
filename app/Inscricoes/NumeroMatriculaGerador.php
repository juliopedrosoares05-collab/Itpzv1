<?php

namespace App\Inscricoes;

use App\Models\AnoLectivo;
use App\Models\Matricula;
use Illuminate\Support\Facades\DB;

class NumeroMatriculaGerador
{
    public function gerar(AnoLectivo $anoLectivo): string
    {
        return DB::transaction(function () use ($anoLectivo) {
            $prefixo = 'MAT-' . $anoLectivo->nome . '-';

            $ultimo = Matricula::query()
                ->where('numero_matricula', 'like', $prefixo . '%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('numero_matricula');

            $sequencia = 1;
            if ($ultimo) {
                $partes = explode('-', $ultimo);
                $ultimoNumero = (int) end($partes);
                $sequencia = $ultimoNumero + 1;
            }

            return $prefixo . str_pad((string) $sequencia, 6, '0', STR_PAD_LEFT);
        });
    }
}
