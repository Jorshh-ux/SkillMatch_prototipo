<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerfilesEstudiantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('perfiles_estudiantes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
        $table->foreignId('carrera_id')->constrained('carreras')->onDelete('restrict');
        $table->foreignId('estatus_alumno_id')->constrained('estatus_alumnos')->onDelete('restrict');
        $table->foreignId('direccion_id')->nullable()->constrained('direcciones')->onDelete('set null');
        $table->string('nombre');
        $table->string('apellidos');
        $table->string('matricula', 30)->unique();
        $table->unsignedTinyInteger('semestre')->nullable();
        $table->string('telefono', 20)->nullable();
        
        // Campos nuevos para su tarjeta / CV digital
        $table->string('titulo_perfil', 100)->nullable(); // Ej: Desarrollador Fullstack Jr.
        $table->text('resumen_profesional')->nullable();
        $table->string('disponibilidad_horario', 100)->nullable(); // Ej: Matutino, Tiempo completo
        $table->string('portafolio_url')->nullable();
        $table->string('cv_url')->nullable();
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
        Schema::dropIfExists('perfiles_estudiantes');
    }
}
