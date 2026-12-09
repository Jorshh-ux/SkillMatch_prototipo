<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model {
    protected $table = 'empresas';
    protected $fillable = [
        'user_id', 'direccion_id', 'razon_social', 'nombre_comercial', 'rfc',
        'sector_industrial', 'telefono_contacto', 'sitio_web', 'descripcion',
        'modalidad_trabajo', 'horario_general', 'lo_que_buscamos', 'logo_url', 'verificada'
    ];
    protected $casts = ['verificada' => 'boolean'];

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function direccion() { return $this->belongsTo(Direccion::class, 'direccion_id'); }
    public function vacantes() { return $this->hasMany(Vacante::class, 'empresa_id'); }
}