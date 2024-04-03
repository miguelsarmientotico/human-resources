<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpExterna extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_externas';
    public $timestamps = true;
    protected $fillable = [
        'organizacion',
        'archivo_id',
        'persona_id',
        'cargo',
        'descripcion_cargo',
        'dedicacion',
        'fecha_inicio',
        'fecha_fin',
    ];
}
