<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pre_registos_estudantes', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 150);
            $table->date('data_nascimento')->nullable();
            $table->char('sexo', 1)->nullable();
            $table->string('tipo_documento', 30)->nullable();
            $table->string('numero_documento', 40)->nullable();
            $table->string('telefone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('morada', 255)->nullable();
            $table->foreignId('curso_id')->constrained('cursos');
            $table->string('regime', 30)->nullable();
            $table->string('centro', 100)->nullable();
            $table->string('estado', 20)->default('pendente');
            $table->timestamp('confirmado_em')->nullable();
            $table->foreignId('confirmado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamps();

            $table->index('estado');
            $table->index(['curso_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_registos_estudantes');
    }
};
