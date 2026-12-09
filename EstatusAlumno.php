<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EstatusAlumno extends Model {
    protected $table = 'estatus_alumnos';
    protected $fillable = ['nombre', 'descripcion', 'puede_hacer_servicio', 'puede_buscar_empleo'];

    public function perfiles() {
        return $this->hasMany(PerfilEstudiante::class, 'estatus_alumno_id');
    }
}