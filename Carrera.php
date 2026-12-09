<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model {
    protected $table = 'carreras';
    protected $fillable = ['institucion_id', 'nombre', 'clave'];

    public function institucion() {
        return $this->belongsTo(Institucion::class, 'institucion_id');
    }

    public function perfiles() {
        return $this->hasMany(PerfilEstudiante::class, 'carrera_id');
    }
}