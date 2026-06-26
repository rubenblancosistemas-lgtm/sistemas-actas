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
        Schema::table('tramites', function (Blueprint $table) {
            // Agregar columna 'impreso' si no existe
            if (!Schema::hasColumn('tramites', 'impreso')) {
                $table->boolean('impreso')->default(false)->after('estado');
            }
            
            // Agregar columna 'fecha_impresion' si no existe
            if (!Schema::hasColumn('tramites', 'fecha_impresion')) {
                $table->timestamp('fecha_impresion')->nullable()->after('impreso');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tramites', function (Blueprint $table) {
            $table->dropColumn(['impreso', 'fecha_impresion']);
        });
    }
};
