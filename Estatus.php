<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Estatus extends Model {
    protected $table = 'estatus';
    protected $fillable = ['nombre', 'contexto', 'color_badge'];
}