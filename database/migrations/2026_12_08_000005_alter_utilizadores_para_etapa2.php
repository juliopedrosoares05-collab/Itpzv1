<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('utilizadores', 'senha_alterada_em')) {
            Schema::table('utilizadores', function (Blueprint $table) {
                $table->timestamp('senha_alterada_em')->nullable()->after('deve_alterar_senha');
            });
        }

        $perfis = ['administrador', 'direcao', 'secretaria', 'tesouraria', 'professor', 'aluno'];
        $now = now();

        foreach ($perfis as $perfil) {
            $existe = DB::table('perfis')->where('name', $perfil)->where('guard_name', 'web')->exists();
            if (! $existe) {
                DB::table('perfis')->insert([
                    'name' => $perfil,
                    'guard_name' => 'web',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if (Schema::hasColumn('utilizadores', 'perfil')) {
            $perfilIds = DB::table('perfis')->where('guard_name', 'web')->pluck('id', 'name');

            $utilizadores = DB::table('utilizadores')->select('id', 'perfil')->get();
            foreach ($utilizadores as $utilizador) {
                $perfil = $utilizador->perfil ?: 'aluno';
                $perfilId = $perfilIds[$perfil] ?? $perfilIds['aluno'] ?? null;
                if (! $perfilId) {
                    continue;
                }

                $jaExiste = DB::table('utilizador_tem_perfis')
                    ->where('perfil_id', $perfilId)
                    ->where('model_type', \App\Models\User::class)
                    ->where('model_id', $utilizador->id)
                    ->exists();

                if (! $jaExiste) {
                    DB::table('utilizador_tem_perfis')->insert([
                        'perfil_id' => $perfilId,
                        'model_type' => \App\Models\User::class,
                        'model_id' => $utilizador->id,
                    ]);
                }
            }

            Schema::table('utilizadores', function (Blueprint $table) {
                $table->dropColumn('perfil');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('utilizadores', 'perfil')) {
            Schema::table('utilizadores', function (Blueprint $table) {
                $table->string('perfil', 30)->default('aluno')->after('senha');
            });
        }

        if (Schema::hasTable('utilizador_tem_perfis')) {
            $rows = DB::table('utilizador_tem_perfis')
                ->join('perfis', 'perfis.id', '=', 'utilizador_tem_perfis.perfil_id')
                ->where('utilizador_tem_perfis.model_type', \App\Models\User::class)
                ->select('utilizador_tem_perfis.model_id', 'perfis.name')
                ->get();

            foreach ($rows as $row) {
                DB::table('utilizadores')->where('id', $row->model_id)->update(['perfil' => $row->name]);
            }
        }

        if (Schema::hasColumn('utilizadores', 'senha_alterada_em')) {
            Schema::table('utilizadores', function (Blueprint $table) {
                $table->dropColumn('senha_alterada_em');
            });
        }
    }
};
