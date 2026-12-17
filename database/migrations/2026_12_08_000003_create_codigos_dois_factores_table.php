<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_dois_factores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->string('codigo_hash');
            $table->string('destino', 30)->nullable();
            $table->timestamp('expira_em');
            $table->timestamp('confirmado_em')->nullable();
            $table->unsignedTinyInteger('tentativas')->default(0);
            $table->timestamp('reenviado_em')->nullable();
            $table->timestamps();

            $table->index(['utilizador_id', 'confirmado_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_dois_factores');
    }
};