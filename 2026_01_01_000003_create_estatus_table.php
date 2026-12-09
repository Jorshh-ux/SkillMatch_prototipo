<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estatus', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50); // Ej: Activa, Pendiente, Aceptado
            $table->string('contexto', 50); // Ej: vacante, postulacion, documento
            $table->string('color_badge', 20)->nullable(); // Útil para mandar a React el color (success, warning, danger)
            $table->timestamps();
            // Evita duplicar el mismo nombre dentro del mismo contexto
            $table->unique(['nombre', 'contexto']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('estatus');
    }
}
