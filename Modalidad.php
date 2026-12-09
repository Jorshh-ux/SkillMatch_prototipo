<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Modalidad extends Model {
    protected $table = 'modalidades';
    protected $fillable = ['nombre', 'descripcion', 'horas_requeridas'];

    public function vacantes() {
        return $this->hasMany(Vacante::class, 'modalidad_id');
    }
}