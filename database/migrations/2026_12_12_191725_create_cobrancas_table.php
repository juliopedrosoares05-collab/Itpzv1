<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cobrancas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudante_id')->constrained('estudantes')->restrictOnDelete();
            $table->foreignId('matricula_id')->nullable()->constrained('matriculas')->nullOnDelete();
            $table->foreignId('tipo_emolumento_id')->constrained('tipos_emolumento')->restrictOnDelete();
            $table->foreignId('ano_lectivo_id')->nullable()->constrained('anos_lectivos')->nullOnDelete();
            $table->string('referencia', 40)->unique();
            $table->string('descricao', 255);
            $table->unsignedBigInteger('valor_centavos');
            $table->date('data_vencimento')->nullable();
            $table->string('estado', 30)->default('pendente');
            $table->string('metodo_pagamento', 50)->nullable();
            $table->string('observacao', 500)->nullable();
            $table->timestamp('pago_em')->nullable();
            $table->foreignId('registado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->foreignId('confirmado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamps();

            $table->index(['estudante_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cobrancas');
    }
};
