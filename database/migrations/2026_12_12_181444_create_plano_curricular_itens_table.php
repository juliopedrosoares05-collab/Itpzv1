<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plano_curricular_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
            $table->foreignId('nivel_academico_id')->constrained('niveis_academicos')->restrictOnDelete();
            $table->foreignId('disciplina_id')->constrained('disciplinas')->restrictOnDelete();
            $table->foreignId('periodo_academico_id')->nullable()->constrained('periodos_academicos')->nullOnDelete();
            $table->unsignedTinyInteger('ordem')->default(1);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['curso_id', 'nivel_academico_id', 'disciplina_id'], 'plano_curricular_item_unico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plano_curricular_itens');
    }
};
