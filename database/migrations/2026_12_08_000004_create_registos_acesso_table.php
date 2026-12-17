<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registos_acesso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilizador_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('utilizador_nome')->nullable();
            $table->string('acao', 30);
            $table->string('ip', 45)->nullable();
            $table->string('agente_utilizador', 1023)->nullable();
            $table->timestamp('criado_em')->useCurrent();

            $table->index(['utilizador_id', 'criado_em']);
            $table->index('acao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registos_acesso');
    }
};