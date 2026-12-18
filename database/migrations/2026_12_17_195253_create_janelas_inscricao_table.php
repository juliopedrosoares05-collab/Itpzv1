<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('janelas_inscricao', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->foreignId('ano_lectivo_id')->nullable()->constrained('anos_lectivos')->nullOnDelete();
            $table->foreignId('periodo_academico_id')->nullable()->constrained('periodos_academicos')->nullOnDelete();
            $table->dateTime('inicio_em');
            $table->dateTime('fim_em');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['activo', 'inicio_em', 'fim_em']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('janelas_inscricao');
    }
};
