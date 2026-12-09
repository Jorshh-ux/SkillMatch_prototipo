<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PerfilEstudiante extends Model {
    protected $table = 'perfiles_estudiantes';
    protected $fillable = [
        'user_id', 'carrera_id', 'estatus_alumno_id', 'direccion_id',
        'nombre', 'apellidos', 'matricula', 'semestre', 'telefono',
        'titulo_perfil', 'resumen_profesional', 'disponibilidad_horario',
        'portafolio_url', 'cv_url'
    ];

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function carrera() { return $this->belongsTo(Carrera::class, 'carrera_id'); }
    public function estatusAlumno() { return $this->belongsTo(EstatusAlumno::class, 'estatus_alumno_id'); }
    public function direccion() { return $this->belongsTo(Direccion::class, 'direccion_id'); }

    public function habilidades() {
        return $this->belongsToMany(Habilidad::class, 'perfil_habilidad', 'perfil_estudiante_id', 'habilidad_id');
    }

    public function solicitudes() {
        return $this->hasMany(SolicitudPostulacion::class, 'perfil_estudiante_id');
    }
}