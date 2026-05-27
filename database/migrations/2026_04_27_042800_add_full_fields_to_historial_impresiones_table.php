<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('historial_impresiones', function (Blueprint $table) {
            if (!Schema::hasColumn('historial_impresiones', 'categoria')) {
                $table->string('categoria')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('historial_impresiones', 'codigo_acta')) {
                $table->string('codigo_acta')->nullable()->after('categoria');
            }
            if (!Schema::hasColumn('historial_impresiones', 'hoja_ruta')) {
                $table->string('hoja_ruta')->nullable()->after('codigo_acta');
            }
            if (!Schema::hasColumn('historial_impresiones', 'tipo_documento')) {
                $table->string('tipo_documento')->nullable()->after('hoja_ruta');
            }
            if (!Schema::hasColumn('historial_impresiones', 'ejemplares')) {
                $table->integer('ejemplares')->default(0)->after('tipo_documento');
            }
            if (!Schema::hasColumn('historial_impresiones', 'pdf_path')) {
                $table->string('pdf_path')->nullable()->after('ejemplares');
            }
            if (!Schema::hasColumn('historial_impresiones', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('pdf_path');
            }
        });
    }
    public function down(): void
    {
        Schema::table('historial_impresiones', function (Blueprint $table) {
            foreach ([
                'categoria', 'codigo_acta', 'hoja_ruta', 'tipo_documento', 'ejemplares', 'pdf_path', 'descripcion'
            ] as $col) {
                if (Schema::hasColumn('historial_impresiones', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
