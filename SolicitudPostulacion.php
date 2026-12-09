<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SolicitudPostulacion extends Model {
    protected $table = 'solicitudes_postulaciones';
    protected $fillable = [
        'perfil_estudiante_id', 'vacante_id', 'estatus_id',
        'comentarios_empresa', 'fecha_inicio', 'fecha_fin'
    ];

    public function perfilEstudiante() { return $this->belongsTo(PerfilEstudiante::class, 'perfil_estudiante_id'); }
    public function vacante() { return $this->belongsTo(Vacante::class, 'vacante_id'); }
    public function estatus() { return $this->belongsTo(Estatus::class, 'estatus_id'); }

    public function documentos() {
        return $this->hasMany(DocumentoTramite::class, 'solicitud_id');
    }

    public function mensajesChat() {
        return $this->hasMany(MensajeChat::class, 'solicitud_id');
    }
}