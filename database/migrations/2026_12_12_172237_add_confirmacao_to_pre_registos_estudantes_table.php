<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            if (! Schema::hasColumn('pre_registos_estudantes', 'estudante_id')) {
                $table->foreignId('estudante_id')->nullable()->after('estado')->constrained('estudantes')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pre_registos_estudantes', function (Blueprint $table) {
            if (Schema::hasColumn('pre_registos_estudantes', 'estudante_id')) {
                $table->dropConstrainedForeignId('estudante_id');
            }
        });
    }
};
