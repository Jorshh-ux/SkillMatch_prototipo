<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudesPostulacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('solicitudes_postulaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfil_estudiante_id')->constrained('perfiles_estudiantes')->onDelete('cascade');
            $table->foreignId('vacante_id')->constrained('vacantes')->onDelete('cascade');
            $table->foreignId('estatus_id')->constrained('estatus')->onDelete('restrict');
            $table->text('comentarios_empresa')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->timestamps();

            $table->unique(['perfil_estudiante_id', 'vacante_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('solicitudes_postulaciones');
    }
}
