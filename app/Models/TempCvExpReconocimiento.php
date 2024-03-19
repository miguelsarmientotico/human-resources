<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpReconocimiento extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_reconocimientos';
    public $timestamps = true;
    protected $fillable = [
        'info_validacion_id',
        'denominacion',
        'organizacion',
        'anio',
        'archivo_id',
    ];
}
