<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpMembresia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_membresias';
    public $timestamps = true;
    protected $fillable = [
        'organizacion',
        'pais',
        'estado',
        'codigo_afiliacion',
        'anio_suscripcion',
        'archivo_id',
        'persona_id',
    ];
}
