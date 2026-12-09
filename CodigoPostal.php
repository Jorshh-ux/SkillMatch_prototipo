<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CodigoPostal extends Model {
    protected $table = 'codigos_postales';
    protected $fillable = ['cp', 'colonia', 'municipio', 'estado'];

    public function direcciones() {
        return $this->hasMany(Direccion::class, 'codigo_postal_id');
    }
}