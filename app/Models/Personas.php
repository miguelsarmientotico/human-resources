<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Personas extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'personas';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'documento_identidad_id',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'info_direccion_id',
        'nacionalidad',
        'sexo',
        'edad',
        'correo_institucional',
        'correo_principal',
        'telefono',
        'celular',
        'estado_civil',
        'grupo_sanguineo',
    ];
}
