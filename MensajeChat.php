<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MensajeChat extends Model {
    protected $table = 'mensajes_chat';
    protected $fillable = ['solicitud_id', 'remitente_user_id', 'mensaje', 'leido'];
    protected $casts = ['leido' => 'boolean'];

    public function solicitud() { return $this->belongsTo(SolicitudPostulacion::class, 'solicitud_id'); }
    public function remitente() { return $this->belongsTo(User::class, 'remitente_user_id'); }
}