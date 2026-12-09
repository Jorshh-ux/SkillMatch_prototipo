<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->foreignId('direccion_id')->nullable()->constrained('direcciones')->onDelete('set null');
            $table->string('razon_social');
            $table->string('nombre_comercial');
            $table->string('rfc', 13)->unique();
            $table->string('sector_industrial')->nullable();
            $table->string('telefono_contacto', 20)->nullable();
            $table->string('sitio_web')->nullable();
            $table->text('descripcion')->nullable();
            // Campos nuevos para la tarjeta pública de la empresa
            $table->string('modalidad_trabajo', 40)->nullable(); // Presencial, Híbrido, Remoto
            $table->string('horario_general', 100)->nullable(); // Ej: Lunes a Viernes 9:00 - 14:00
            $table->text('lo_que_buscamos')->nullable();
            $table->string('logo_url')->nullable();
            $table->boolean('verificada')->default(false);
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
        Schema::dropIfExists('empresas');
    }
}
