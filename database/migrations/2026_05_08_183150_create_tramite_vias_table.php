<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tramite_vias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tramite_id')->constrained()->onDelete('cascade');
            
            // Orden en la cadena: 1, 2, 3... (el último es el Destinatario Final "A:")
            $table->tinyInteger('orden')->comment('1=VÍA 1, 2=VÍA 2, 3=VÍA 3, 99=Destinatario Final A:');
            
            // Tipo de paso
            $table->enum('tipo', ['via', 'destinatario_final'])->default('via');
            
            // Datos del destinatario/vía (flexible: interno o externo)
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('nombre_completo')->nullable();
            $table->string('cargo')->nullable();
            $table->string('unidad')->nullable();
            
            // Estado del paso en la Hoja de Ruta
            $table->enum('estado', [
                'pendiente',      // Aún no llega a este paso
                'en_proceso',     // Llegó, está siendo revisado
                'firmado',        // Firmó y derivó al siguiente
                'observado',      // Rechazado/observado
                'completado'      // Llegó al destinatario final y cerró
            ])->default('pendiente');
            
            // Trazabilidad
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_recepcion')->nullable();
            $table->timestamp('fecha_firma')->nullable();
            $table->string('firma_hash')->nullable(); // Para validez legal
            
            $table->timestamps();
            
            // Índices para consultas rápidas
            $table->index(['tramite_id', 'orden']);
            $table->index(['estado', 'fecha_recepcion']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tramite_vias');
    }
};