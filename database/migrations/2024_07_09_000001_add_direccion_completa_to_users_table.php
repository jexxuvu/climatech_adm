<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pais')->nullable()->after('telefono');
            $table->string('estado_dir')->nullable()->after('pais');
            $table->string('ciudad')->nullable()->after('estado_dir');
            $table->string('calle')->nullable()->after('ciudad');
            $table->string('numero_exterior')->nullable()->after('calle');
            $table->string('localidad')->nullable()->after('numero_exterior');
            $table->string('ccp')->nullable()->after('localidad');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pais', 'estado_dir', 'ciudad', 'calle', 'numero_exterior', 'localidad', 'ccp']);
        });
    }
}; 