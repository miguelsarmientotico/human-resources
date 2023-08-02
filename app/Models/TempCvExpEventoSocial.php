<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpEventoSocial extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_evento_sociales';
    public $timestamps = true;
    protected $fillable = [
        'temp_info_cv_id',
        'tipo_actividad',
        'tipo_participacion',
        'fecha',
        'archivo_id',
    ];
}
