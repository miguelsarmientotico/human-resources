<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpEventoProfesional extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_evento_profesionales';
    public $timestamps = true;
    protected $fillable = [
        'info_validacion_id',
        'tipo_actividad',
        'tipo_participacion',
        'fecha',
        'archivo_id',
        'financiamiento',
        'denominacion_convenio',
        'institucion',
        'finalidad',
        'resolucion',
        'duracion',
        'participacion',
    ];
}
