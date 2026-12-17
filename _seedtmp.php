<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

foreach ([User::PERFIL_ADMINISTRADOR,User::PERFIL_DIRECAO,User::PERFIL_SECRETARIA,User::PERFIL_TESOURARIA,User::PERFIL_PROFESSOR,User::PERFIL_ALUNO] as $perfil) {
    Role::query()->firstOrCreate(['name' => $perfil, 'guard_name' => 'web']);
}

$users = [
    ['utilizador'=>'admin','nome'=>'Administrador do Sistema','email'=>'admin@instituto.local','senha'=>'Admin@12345','perfil'=>User::PERFIL_ADMINISTRADOR],
    ['utilizador'=>'direcao','nome'=>'Dire??o','email'=>'direcao@instituto.local','senha'=>'Direcao@123','perfil'=>User::PERFIL_DIRECAO],
    ['utilizador'=>'tesouraria','nome'=>'Tesouraria','email'=>'tesouraria@instituto.local','senha'=>'Tesouraria@123','perfil'=>User::PERFIL_TESOURARIA],
    ['utilizador'=>'secretaria','nome'=>'Secretaria','email'=>'secretaria@instituto.local','senha'=>'Secretaria@123','perfil'=>User::PERFIL_SECRETARIA],
    ['utilizador'=>'professor','nome'=>'Professor','email'=>'professor@instituto.local','senha'=>'Professor@123','perfil'=>User::PERFIL_PROFESSOR],
    ['utilizador'=>'2026001','nome'=>'Aluno Teste','email'=>'aluno@instituto.local','senha'=>'Aluno@123','perfil'=>User::PERFIL_ALUNO],
];

foreach ($users as $u) {
    $user = User::query()->updateOrCreate(
        ['utilizador' => $u['utilizador']],
        [
            'nome' => $u['nome'],
            'email' => $u['email'],
            'telefone' => null,
            'senha' => Hash::make($u['senha']),
            'deve_alterar_senha' => true,
            'activo' => true,
        ]
    );
    $user->syncRoles([$u['perfil']]);
}

echo "ok\n";
