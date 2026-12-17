<?php

namespace App\Estudantes;

use App\Models\Curso;
use App\Models\Estudante;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class NumeroEstudanteGerador
{
    public function gerar(int $cursoId, int $anoIngresso): string
    {
        return DB::transaction(function () use ($cursoId, $anoIngresso) {
            $curso = Curso::query()
                ->whereKey($cursoId)
                ->lockForUpdate()
                ->first();

            if (! $curso || ! $curso->prefixo_matricula) {
                throw new RuntimeException('Curso inválido para geração de número de estudante.');
            }

            $prefixo = str_pad((string) $curso->prefixo_matricula, 2, '0', STR_PAD_LEFT);

            $ultimo = Estudante::query()
                ->where('curso_id', $cursoId)
                ->where('ano_ingresso', $anoIngresso)
                ->lockForUpdate()
                ->orderByDesc('numero_estudante')
                ->value('numero_estudante');

            $sequencia = 1;
            if ($ultimo) {
                $partes = explode('.', $ultimo);
                if (count($partes) === 3 && is_numeric($partes[1])) {
                    $sequencia = ((int) $partes[1]) + 1;
                }
            }

            do {
                $numero = sprintf('%s.%04d.%d', $prefixo, $sequencia, $anoIngresso);
                $existe = Estudante::query()->where('numero_estudante', $numero)->exists();
                $sequencia++;
            } while ($existe);

            return $numero;
        });
    }
}
