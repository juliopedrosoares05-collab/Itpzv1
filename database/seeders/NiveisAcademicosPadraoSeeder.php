<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\NivelAcademico;
use Illuminate\Database\Seeder;

class NiveisAcademicosPadraoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Curso::query()->where('activo', true)->orderBy('id')->get() as $curso) {
            $duracao = max(1, (int) ($curso->duracao_anos ?: 3));

            for ($ordem = 1; $ordem <= $duracao; $ordem++) {
                NivelAcademico::query()->updateOrCreate(
                    ['curso_id' => $curso->id, 'nome' => $ordem.'º Ano'],
                    ['ordem' => $ordem, 'activo' => true]
                );
            }
        }
    }
}
