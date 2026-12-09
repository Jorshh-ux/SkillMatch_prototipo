<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Habilidad extends Model {
    protected $table = 'habilidades';
    protected $fillable = ['nombre', 'area'];

    public function perfiles() {
        return $this->belongsToMany(PerfilEstudiante::class, 'perfil_habilidad', 'habilidad_id', 'perfil_estudiante_id');
    }

    public function vacantes() {
        return $this->belongsToMany(Vacante::class, 'vacante_habilidad', 'habilidad_id', 'vacante_id');
    }
}