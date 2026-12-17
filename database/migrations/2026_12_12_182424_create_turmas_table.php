<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turmas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ano_lectivo_id')->constrained('anos_lectivos')->restrictOnDelete();
            $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
            $table->foreignId('nivel_academico_id')->constrained('niveis_academicos')->restrictOnDelete();
            $table->string('codigo', 40);
            $table->string('nome', 120);
            $table->string('turno', 40)->nullable();
            $table->unsignedSmallInteger('capacidade')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['ano_lectivo_id', 'codigo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turmas');
    }
};
