<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpRegProfesional extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_reg_profesionales';
    public $timestamps = true;
    protected $fillable = [
        'info_validacion_id',
        'organizacion',
        'nro_registro',
        'estado',
        'archivo_id',
    ];
}

