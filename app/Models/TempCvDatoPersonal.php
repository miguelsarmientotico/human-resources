<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class TempCvDatoPersonal extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_datos_personales';
    public $timestamps = true;
    protected $fillable = [
        'nombres_apellidos',
        'dni',
        'direccion_real',
        'direccion_dni',
        'correo_institucional',
        'correo_personal',
        'celular',
        'codigo_docente',
        'nacionalidad',
        'anio_ingreso',
        'regimen',
        'categoria'
    ];

}
