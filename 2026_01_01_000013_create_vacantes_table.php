<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVacantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vacantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->onDelete('cascade');
            $table->foreignId('modalidad_id')->constrained('modalidades')->onDelete('restrict');
            $table->foreignId('direccion_id')->nullable()->constrained('direcciones')->onDelete('set null');
            $table->foreignId('estatus_id')->constrained('estatus')->onDelete('restrict');
            $table->string('titulo');
            $table->text('descripcion');
            $table->text('requisitos')->nullable();
            $table->decimal('apoyo_economico', 10, 2)->nullable();
            $table->unsignedInteger('cupos_disponibles')->default(1);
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
        Schema::dropIfExists('vacantes');
    }
}
