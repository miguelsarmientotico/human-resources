<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpDocencia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_docencias';
    public $timestamps = true;
    protected $fillable = [
        'temp_info_cv_id',
        'institucion',
        'regimen_dedicacion',
        'categoria_docente',
        'fecha_inicio',
        'fecha_fin',
        'archivo_id',
        'info_validacion_id'
    ];
}
