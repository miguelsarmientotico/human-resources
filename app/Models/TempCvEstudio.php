<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvEstudio extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_estudios';
    public $timestamps = true;
    protected $fillable = [
        'temp_info_cv_id',
        'fecha_obtencion',
        'grado_academico',
        'disciplina',
        'institucion',
        'archivo_id',
    ];

}
