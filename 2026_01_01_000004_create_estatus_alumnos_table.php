<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstatusAlumnosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estatus_alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique(); // Ej: Estudiante Activo, Pasante, Egresado, Titulado, Baja Temporal
            $table->string('descripcion')->nullable();
            $table->boolean('puede_hacer_servicio')->default(false); // Regla de negocio útil para filtrar    
            $table->boolean('puede_buscar_empleo')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('estatus_alumnos');
    }
}
