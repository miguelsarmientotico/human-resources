<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpRegProfesional extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_reg_profesionales';
    public $timestamps = true;
    protected $fillable = [
        'organizacion',
        'nro_registro',
        'estado',
        'colegio_profesional',
        'codigo_colegio',
        'archivo_id',
        'persona_id',
    ];
}
