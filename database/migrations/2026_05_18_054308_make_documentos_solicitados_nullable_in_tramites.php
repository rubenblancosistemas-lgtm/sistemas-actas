<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tramites', function (Blueprint $table) {
            // Hacer nullable el campo documentos_solicitados
            $table->json('documentos_solicitados')->nullable()->change();
        });
        
        // Actualizar registros existentes que tengan NULL o vacío
        DB::table('tramites')
            ->whereNull('documentos_solicitados')
            ->update(['documentos_solicitados' => json_encode([])]);
    }

    public function down(): void
    {
        Schema::table('tramites', function (Blueprint $table) {
            // Revertir a NOT NULL (solo si todos los registros tienen valor)
            $table->json('documentos_solicitados')->nullable(false)->change();
        });
    }
};
