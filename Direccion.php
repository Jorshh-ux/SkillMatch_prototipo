<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Direccion extends Model {
    protected $table = 'direcciones';
    protected $fillable = ['codigo_postal_id', 'calle', 'numero_exterior', 'numero_interior', 'referencias'];

    public function codigoPostal() {
        return $this->belongsTo(CodigoPostal::class, 'codigo_postal_id');
    }
}