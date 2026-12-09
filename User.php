<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Muy útil para conectar con React

class User extends Authenticatable {
    use HasApiTokens, Notifiable;

    protected $fillable = ['role_id', 'email', 'password', 'activo'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'activo' => 'boolean'];

    public function role() {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function perfilEstudiante() {
        return $this->hasOne(PerfilEstudiante::class, 'user_id');
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, 'user_id');
    }
}