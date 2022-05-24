<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempPersona extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_personas';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'id',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        // 'info_direccion_id',
        'nacionalidad',
        'sexo',
        'correo_institucional',
        'correo_principal',
        'estado_civil',    
        'grupo_sanguineo',
        'fecha_nacimiento',
    ];
}
