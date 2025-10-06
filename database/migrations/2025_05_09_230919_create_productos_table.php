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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();

            $table->foreignId('marca_id')
            ->constrained('marcas')
            ->onUpdate('cascade')
            ->onDelete('restrict');
    
        $table->foreignId('tipo_id')
            ->constrained('tipos')
            ->onUpdate('cascade')
            ->onDelete('restrict');
    
        $table->foreignId('subtipo_id')
            ->constrained('subtipos')
            ->onUpdate('cascade')
            ->onDelete('restrict');
    
        $table->foreignId('presentacion_id')
            ->constrained('presentaciones')
            ->onUpdate('cascade')
            ->onDelete('restrict');
    
        $table->decimal('precio', 8, 2);
        $table->integer('existencia');
        $table->decimal('descuento', 5, 2)->default(0.00);


        $table->string('imagen_1')->nullable();
        $table->string('imagen_2')->nullable();
        $table->string('imagen_3')->nullable();
        $table->string('modelo_3d')->nullable();
        $table->enum('estado', ['activo', 'descontinuado'])->default('activo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
