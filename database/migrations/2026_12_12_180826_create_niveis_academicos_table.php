<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niveis_academicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
            $table->string('nome', 60);
            $table->unsignedTinyInteger('ordem')->default(1);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['curso_id', 'nome']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveis_academicos');
    }
};
