<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('janelas_inscricao', function (Blueprint $table) {
            $table->dropConstrainedForeignId('periodo_academico_id');
            $table->dropConstrainedForeignId('ano_lectivo_id');
            $table->unsignedSmallInteger('ano')->after('nome');
            $table->unsignedTinyInteger('semestre')->after('ano');
        });
    }

    public function down(): void
    {
        Schema::table('janelas_inscricao', function (Blueprint $table) {
            $table->dropColumn(['ano', 'semestre']);
            $table->foreignId('ano_lectivo_id')->nullable()->constrained('anos_lectivos')->nullOnDelete();
            $table->foreignId('periodo_academico_id')->nullable()->constrained('periodos_academicos')->nullOnDelete();
        });
    }
};
