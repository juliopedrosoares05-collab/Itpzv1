<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_inscricao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pre_registo_estudante_id')->constrained('pre_registos_estudantes')->cascadeOnDelete();
            $table->string('tipo', 60);
            $table->string('nome_original');
            $table->string('caminho');
            $table->string('mime_type', 120)->nullable();
            $table->unsignedInteger('tamanho_bytes')->nullable();
            $table->string('estado', 20)->default('pendente'); // pendente, aprovado, rejeitado
            $table->text('observacao')->nullable();
            $table->foreignId('validado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamp('validado_em')->nullable();
            $table->timestamps();

            $table->unique(['pre_registo_estudante_id', 'tipo']);
            $table->index(['pre_registo_estudante_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_inscricao');
    }
};
