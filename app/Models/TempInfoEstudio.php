<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TempInfoEstudio extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_idiomas';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'grado_id',
        'escuela_grado',
        'institucion_id',
        'fecha_obtencion',
        'validado_sunedu' ,
        'documento_legajo_id',
        'persona_id',
      ];

}
