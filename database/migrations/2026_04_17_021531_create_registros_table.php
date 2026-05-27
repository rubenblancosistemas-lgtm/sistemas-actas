<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('registros', function (Blueprint $table) {
            $table->id();
            $table->string('numero_contrato');
            $table->string('codigo_identificacion')->unique();
            $table->string('al_contrato')->nullable();
            $table->string('objeto_proyecto')->nullable();
            $table->decimal('monto', 15, 2);
            $table->foreignId('empresa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tipo_contrato_id')->constrained('tipos_contrato')->cascadeOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('registros');
    }
};
