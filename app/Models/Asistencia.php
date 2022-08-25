<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asistencia extends Model
{
    use HasFactory, SoftDeletes;
   
    protected $table = 'asistencias';

    public function informacion_rol(){
        return $this->belongsTo(InformacionRol::class, 'informacion_rol_id', 'id');
    }

    public function justificaciones(){
        return $this->hasMany(Justificacion::class, 'asistencia_id', 'id');
    }
}
