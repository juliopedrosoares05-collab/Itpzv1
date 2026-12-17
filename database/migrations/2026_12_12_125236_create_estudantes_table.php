<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudantes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_estudante', 30)->unique();
            $table->string('nome_completo', 150);
            $table->char('sexo', 1)->nullable();
            $table->date('data_nascimento')->nullable();
            $table->string('naturalidade', 100)->nullable();
            $table->string('provincia', 100)->nullable();
            $table->string('distrito', 100)->nullable();
            $table->string('bi_numero', 40)->nullable()->unique();
            $table->string('nuit', 30)->nullable();
            $table->string('telefone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('morada')->nullable();
            $table->string('nome_pai', 150)->nullable();
            $table->string('nome_mae', 150)->nullable();
            $table->foreignId('curso_id')->constrained('cursos');
            $table->unsignedSmallInteger('ano_ingresso');
            $table->string('regime', 30)->nullable();
            $table->string('centro', 100)->nullable();
            $table->string('turno', 30)->nullable();
            $table->string('estado_civil', 30)->nullable();
            $table->text('observacoes')->nullable();
            $table->boolean('activo')->default(true);
            $table->foreignId('utilizador_id')->nullable()->unique()->constrained('utilizadores')->nullOnDelete();
            $table->foreignId('registado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamps();

            $table->index(['curso_id', 'ano_ingresso']);
            $table->index('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudantes');
    }
};
