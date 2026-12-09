<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Vacante extends Model {
    protected $table = 'vacantes';
    protected $fillable = [
        'empresa_id', 'modalidad_id', 'direccion_id', 'estatus_id',
        'titulo', 'descripcion', 'requisitos', 'apoyo_economico', 'cupos_disponibles'
    ];

    public function empresa() { return $this->belongsTo(Empresa::class, 'empresa_id'); }
    public function modalidad() { return $this->belongsTo(Modalidad::class, 'modalidad_id'); }
    public function direccion() { return $this->belongsTo(Direccion::class, 'direccion_id'); }
    public function estatus() { return $this->belongsTo(Estatus::class, 'estatus_id'); }

    public function habilidades() {
        return $this->belongsToMany(Habilidad::class, 'vacante_habilidad', 'vacante_id', 'habilidad_id');
    }

    public function solicitudes() {
        return $this->hasMany(SolicitudPostulacion::class, 'vacante_id');
    }
}