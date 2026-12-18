<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            User::PERFIL_ADMINISTRADOR,
            User::PERFIL_DIRECAO,
            User::PERFIL_SECRETARIA,
            User::PERFIL_TESOURARIA,
            User::PERFIL_PROFESSOR,
            User::PERFIL_ALUNO,
        ] as $perfil) {
            Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
        }

        $admin = User::query()->updateOrCreate(
            ['utilizador' => 'admin'],
            [
                'nome' => 'Administrador do Sistema',
                'email' => 'admin@instituto.local',
                'telefone' => null,
                'senha' => Hash::make('Admin@12345'),
                'deve_alterar_senha' => true,
                'activo' => true,
            ]
        );

        $admin->syncRoles([User::PERFIL_ADMINISTRADOR]);

        $cursos = [
            ['codigo' => 'TMG', 'nome' => 'Técnico de Medicina Geral', 'prefixo_matricula' => '01', 'activo' => true],
            ['codigo' => 'EG', 'nome' => 'Enfermagem Geral', 'prefixo_matricula' => '02', 'activo' => true],
            ['codigo' => 'ESMI', 'nome' => 'Saúde Materno Infantil', 'prefixo_matricula' => '03', 'activo' => true],
        ];

        foreach ($cursos as $curso) {
            \App\Models\Curso::query()->updateOrCreate(['codigo' => $curso['codigo']], $curso);
        }

        foreach (['Laboral', 'P\xc3\xb3s-laboral', 'Regular'] as $nome) {
            \App\Models\Regime::query()->updateOrCreate(['nome' => $nome], ['nome' => $nome, 'activo' => true]);
        }
        foreach (['Mocuba'] as $nome) {
            \App\Models\Centro::query()->updateOrCreate(['nome' => $nome], ['nome' => $nome, 'activo' => true]);
        }

        $this->call(TiposEmolumentoPadraoSeeder::class);
        $this->call(NiveisAcademicosPadraoSeeder::class);
    }
}
