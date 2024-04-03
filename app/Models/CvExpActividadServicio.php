<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpActividadServicio extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_actividad_servicios';
    public $timestamps = true;
    protected $fillable = [
        'organizacion',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'archivo_id',
        'persona_id',
    ];
}
