<?php

namespace Database\Seeders;

use App\Models\TipoEmolumento;
use Illuminate\Database\Seeder;

class TiposEmolumentoPadraoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            [
                'codigo' => 'MENSALIDADE',
                'nome' => 'Mensalidade',
                'descricao' => 'Mensalidade mensal do estudante.',
                'permite_auto_servico_aluno' => true,
                'activo' => true,
            ],
            [
                'codigo' => 'MATRICULA',
                'nome' => 'Matrícula',
                'descricao' => 'Taxa de matrícula paga no processo de pré-inscrição.',
                'permite_auto_servico_aluno' => false,
                'activo' => true,
            ],
            [
                'codigo' => 'DECLARAÇÃO',
                'nome' => 'Taxa de declaração',
                'descricao' => 'Emolumento para emissão de declaração.',
                'permite_auto_servico_aluno' => true,
                'activo' => true,
            ],
            [
                'codigo' => 'CERTIFICADO',
                'nome' => 'Taxa de certificado',
                'descricao' => 'Emolumento para emissão de certificado.',
                'permite_auto_servico_aluno' => true,
                'activo' => true,
            ],
            [
                'codigo' => 'RECORRENCIA',
                'nome' => 'Taxa de recorrência',
                'descricao' => 'Emolumento para pedido de recorrência.',
                'permite_auto_servico_aluno' => true,
                'activo' => true,
            ],
        ];

        foreach ($tipos as $tipo) {
            TipoEmolumento::query()->updateOrCreate(
                ['codigo' => $tipo['codigo']],
                $tipo
            );
        }
    }
}
