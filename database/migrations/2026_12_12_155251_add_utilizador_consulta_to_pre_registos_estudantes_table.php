<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->string('utilizador_consulta', 60)->nullable()->unique()->after('codigo_protocolo');
        });
    }

    public function down(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->dropUnique(['utilizador_consulta']);
            $table->dropColumn('utilizador_consulta');
        });
    }
};
