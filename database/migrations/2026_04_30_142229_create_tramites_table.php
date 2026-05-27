<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tramites', function (Blueprint $table) {
            $table->id();
            $table->string('numero_cite')->unique();
            $table->date('fecha_emision');
            $table->date('fecha_recepcion')->nullable();
            
            // Destinatario
            $table->string('destinatario_nombre');
            $table->string('destinatario_cargo');
            $table->string('destinatario_unidad');
            
            // Vías (personas por quien pasa)
            $table->json('vias')->nullable();
            
            // Referencia y Asunto
            $table->string('referencia')->nullable();
            $table->text('asunto');
            $table->text('cuerpo_documento');
            
            // Documentos solicitados
            $table->json('documentos_solicitados');
            
            // Contrato relacionado
            $table->foreignId('registro_id')->nullable()->constrained('registros')->onDelete('set null');
            
            // Estado del trámite
            $table->enum('estado', ['pendiente', 'en_proceso', 'concluido', 'archivado'])->default('pendiente');
            
            // Observaciones
            $table->text('observaciones')->nullable();
            
            // Usuario que registra
            $table->foreignId('user_id')->constrained();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tramites');
    }
};