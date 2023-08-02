<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpExterna extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_externas';
    public $timestamps = true;
    protected $fillable = [
        'temp_info_cv_id',
        'organizacion',
        'cargo',
        'descripcion_cargo',
        'dedicacion',
        'fecha_inicio',
        'fecha_fin'
    ];
}
