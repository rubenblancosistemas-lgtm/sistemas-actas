<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cargo')->nullable()->after('email');
            $table->string('unidad')->nullable()->after('cargo');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo')->after('unidad');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['cargo', 'unidad', 'estado']);
        });
    }
};
