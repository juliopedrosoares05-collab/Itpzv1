<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabelas_precos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_emolumento_id')->constrained('tipos_emolumento')->restrictOnDelete();
            $table->foreignId('curso_id')->nullable()->constrained('cursos')->nullOnDelete();
            $table->foreignId('ano_lectivo_id')->nullable()->constrained('anos_lectivos')->nullOnDelete();
            $table->unsignedBigInteger('valor_centavos');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['tipo_emolumento_id', 'curso_id', 'ano_lectivo_id'], 'tabelas_precos_contexto_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabelas_precos');
    }
};
