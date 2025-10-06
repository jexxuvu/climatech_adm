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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();

            $table->string('usuario', 20)->unique();
            $table->string('contrasena', 1024);
            $table->string('nombres', 60);
            $table->string('apellidos', 60);
            $table->string('imagen', 200);
            $table->enum('rol', ['maestro','supervisor','operador']);
            $table->enum('estado', ['activo','suspension','baja']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
