<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cobranca_id')->unique()->constrained('cobrancas')->restrictOnDelete();
            $table->string('numero_recibo', 40)->unique();
            $table->dateTime('emitido_em');
            $table->foreignId('emitido_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->unsignedBigInteger('valor_centavos');
            $table->string('observacao', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos');
    }
};
