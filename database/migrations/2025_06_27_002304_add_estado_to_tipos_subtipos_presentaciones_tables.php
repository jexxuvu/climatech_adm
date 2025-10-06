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
        Schema::table('tipos', function (Blueprint $table) {
            $table->enum('estado', ['activo', 'inactivo'])->default('activo')->after('imagen');
        });
        
        Schema::table('subtipos', function (Blueprint $table) {
            $table->enum('estado', ['activo', 'inactivo'])->default('activo')->after('imagen');
        });
        
        Schema::table('presentaciones', function (Blueprint $table) {
            $table->enum('estado', ['activa', 'inactiva'])->default('activa')->after('imagen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tipos', function (Blueprint $table) {
            $table->dropColumn('estado');
        });
        
        Schema::table('subtipos', function (Blueprint $table) {
            $table->dropColumn('estado');
        });
        
        Schema::table('presentaciones', function (Blueprint $table) {
            $table->dropColumn('estado');
        });
    }
};
