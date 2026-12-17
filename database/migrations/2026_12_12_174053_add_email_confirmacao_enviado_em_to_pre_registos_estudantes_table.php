<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->timestamp('email_confirmacao_enviado_em')->nullable()->after('confirmado_em');
        });
    }

    public function down(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->dropColumn('email_confirmacao_enviado_em');
        });
    }
};
