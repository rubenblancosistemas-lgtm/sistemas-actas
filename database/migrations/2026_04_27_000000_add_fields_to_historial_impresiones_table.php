<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('historial_impresiones', function (Blueprint $table) {
            $table->string('categoria')->default('Acta de Entrega')->after('user_id');
            $table->string('codigo_acta')->nullable()->after('categoria');
            $table->string('hoja_ruta')->nullable()->after('codigo_acta');
            $table->string('tipo_documento')->nullable()->after('hoja_ruta');
            $table->integer('ejemplares')->default(0)->after('tipo_documento');
            $table->string('pdf_path')->nullable()->after('ejemplares');
            $table->text('descripcion')->nullable()->after('pdf_path');
        });
    }

    public function down(): void
    {
        Schema::table('historial_impresiones', function (Blueprint $table) {
            $table->dropColumn(['categoria', 'codigo_acta', 'hoja_ruta', 'tipo_documento', 'ejemplares', 'pdf_path', 'descripcion']);
        });
    }
};
