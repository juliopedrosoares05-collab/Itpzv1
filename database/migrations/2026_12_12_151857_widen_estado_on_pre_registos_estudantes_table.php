<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->string('estado', 30)->default('inscrito_por_cadastrar')->change();
        });
    }

    public function down(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            $table->string('estado', 20)->default('pendente')->change();
        });
    }
};
