<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpDocencia extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_docencias';
    public $timestamps = true;
    protected $fillable = [
        'institucion',
        'regimen_dedicacion',
        'categoria_docente',
        'fecha_inicio',
        'fecha_fin',
        'archivo_id',
        'persona_id',
    ];
}
