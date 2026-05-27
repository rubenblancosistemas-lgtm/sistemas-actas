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
        // 1. Tabla principal de ACTAS (Datos del documento y destinatario)
        Schema::create('actas', function (Blueprint $table) {
            $table->id();
            
            // Datos del Acta (Según tu Word: UAC/AL/Nº 001...)
            $table->string('numero_acta');           // 001, 002, 003...
            $table->string('codigo_interno');        // UAC/AL/Nº 001/GAMEA-71514-2025
            $table->string('hoja_ruta');             // GAMEA-71514-2025
            
            // Ubicación y Fecha desglosada para el PDF
            $table->string('ciudad')->default('El Alto');
            $table->time('hora_entrega');
            $table->integer('dia_entrega');
            $table->string('mes_entrega');           // Enero, Febrero, etc.
            $table->integer('anio_entrega');
            
            // Destinatario
            $table->string('nombre_destinatario');
            $table->string('ci_destinatario');
            
            // Relación con el contrato
            $table->foreignId('registro_id')->constrained('registros')->onDelete('cascade');
            
            $table->timestamps();
        });

        // 2. Tabla para DOCUMENTOS (pueden ser varios por acta)
        Schema::create('acta_documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acta_id')->constrained('actas')->onDelete('cascade');
            
            $table->string('tipo_documento');       // Contrato, Resolución, etc.
            $table->string('nombre_documento');     // Descripción (Ej: DE OBRA Nº 555/25)
            $table->string('numero_documento');     // Nº 555/25
            $table->string('codigo_adicional')->nullable(); // Código secundario
            $table->integer('cantidad_ejemplares');
            $table->string('tipo_copia');           // 'Fotostática legalizada' o 'Copia simple'
            $table->integer('orden');               // Para ordenar en la lista
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acta_documentos');
        Schema::dropIfExists('actas');
    }
};