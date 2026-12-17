<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilizadores', function (Blueprint $table): void {
            $table->id();
            $table->string('nome');
            $table->string('utilizador', 50)->unique();
            $table->string('email')->nullable()->unique();
            $table->string('telefone', 30)->nullable();
            $table->string('senha');
            $table->boolean('deve_alterar_senha')->default(true);
            $table->timestamp('senha_alterada_em')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('ultimo_acesso_em')->nullable();
            $table->string('token_lembrar', 100)->nullable();
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('actualizado_em')->nullable();
            $table->softDeletes('apagado_em');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('utilizadores');
    }
};
