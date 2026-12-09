<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Institucion extends Model {
    protected $table = 'instituciones';
    protected $fillable = ['direccion_id', 'nombre', 'clave_cct', 'telefono', 'correo_institucional'];

    public function direccion() {
        return $this->belongsTo(Direccion::class, 'direccion_id');
    }

    public function carreras() {
        return $this->hasMany(Carrera::class, 'institucion_id');
    }
}