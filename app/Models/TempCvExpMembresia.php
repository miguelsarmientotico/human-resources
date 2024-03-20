<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpMembresia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_membresias';
    public $timestamps = true;
    protected $fillable = [
        'info_validacion_id',
        'organizacion',
        'pais',
        'estado',
        'archivo_id',
    ];
}