<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cobrancas', function (Blueprint $table) {
            $table->index(['estudante_id', 'tipo_emolumento_id', 'periodo_referencia'], 'cobrancas_estudante_tipo_periodo_idx');
        });
    }

    public function down(): void
    {
        Schema::table('cobrancas', function (Blueprint $table) {
            $table->dropIndex('cobrancas_estudante_tipo_periodo_idx');
        });
    }
};
