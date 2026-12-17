<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->string('codigo_protocolo', 20)->nullable()->unique()->after('id');
            $table->string('senha_consulta_hash')->nullable()->after('centro');
        });
    }

    public function down(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->dropUnique(['codigo_protocolo']);
            $table->dropColumn(['codigo_protocolo', 'senha_consulta_hash']);
        });
    }
};
