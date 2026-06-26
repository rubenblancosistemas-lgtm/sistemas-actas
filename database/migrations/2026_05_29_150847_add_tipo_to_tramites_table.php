<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tramites', function (Blueprint $table) {
        $table->string('tipo')->default('vias')->after('estado');
    });
}

public function down()
{
    Schema::table('tramites', function (Blueprint $table) {
        $table->dropColumn('tipo');
    });
}
};
