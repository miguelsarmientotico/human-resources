<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempPersonaFamilia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_persona_familiares';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'nacionalidad',
        'sexo',
        'fecha_nacimiento',
        'correo_institucional',
        'correo_principal',
        'estado_civil',
        'grupo_sanguineo',
        'path',
    ];
}
