<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TempCvExpActividadServicio extends Model
{
    
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_actividad_servicios';
    public $timestamps = true;
    protected $fillable = [
        'temp_info_cv_id',
        'organizacion',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'archivo_id',
    ];
}
