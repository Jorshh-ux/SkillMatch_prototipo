<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DocumentoTramite extends Model {
    protected $table = 'documentos_tramite';
    protected $fillable = ['solicitud_id', 'estatus_id', 'nombre_documento', 'archivo_url', 'observaciones'];

    public function solicitud() { return $this->belongsTo(SolicitudPostulacion::class, 'solicitud_id'); }
    public function estatus() { return $this->belongsTo(Estatus::class, 'estatus_id'); }
}