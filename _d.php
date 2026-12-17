<?php
// quick debug via artisan bootstrap
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force'=>true,'--seed'=>false]);
$u=\App\Models\User::factory()->create(['utilizador'=>'t1','senha'=>\Illuminate\Support\Facades\Hash::make('SenhaAluno123'),'deve_alterar_senha'=>false,'activo'=>true]);
$u->syncRoles([\App\Models\User::PERFIL_ALUNO]);
// can't use test() helper here; skip
