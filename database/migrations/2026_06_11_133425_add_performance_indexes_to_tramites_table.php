<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tramites', function (Blueprint $table) {
            $table->index('fecha_emision');
            $table->index('estado');
            $table->index('tipo');
            $table->index('destinatario_unidad');
            $table->index('user_id');
            $table->index('impreso');
            $table->index(['fecha_emision', 'estado']);
            $table->index(['fecha_emision', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::table('tramites', function (Blueprint $table) {
            $table->dropIndex(['fecha_emision']);
            $table->dropIndex(['estado']);
            $table->dropIndex(['tipo']);
            $table->dropIndex(['destinatario_unidad']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['impreso']);
            $table->dropIndex(['fecha_emision', 'estado']);
            $table->dropIndex(['fecha_emision', 'tipo']);
        });
    }
};