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
        Schema::table('subtipos', function (Blueprint $table) {
            // Eliminar la clave foránea
            $table->dropForeign(['tipo_id']);
            $table->dropColumn('tipo_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subtipos', function (Blueprint $table) {
            $table->unsignedBigInteger('tipo_id')->nullable()->after('nombre');
            $table->foreign('tipo_id')->references('id')->on('tipos')->onDelete('cascade');
        });
    }
};
