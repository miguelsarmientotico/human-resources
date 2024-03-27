<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpReconocimiento extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_reconocimientos';
    public $timestamps = true;
    protected $fillable = [
        'denominacion',
        'organizacion',
        'anio',
        'archivo_id',
        'persona_id',
    ];
}
