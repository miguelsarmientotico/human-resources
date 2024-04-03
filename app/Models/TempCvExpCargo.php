<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpCargo extends Model
{
    
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_cargos';
    public $timestamps = true;
    protected $fillable = [
        'institucion',
        'cargo',
        'fecha_inicio',
        'fecha_fin',
        'archivo_id',
        'info_validacion_id'
    ];
}
