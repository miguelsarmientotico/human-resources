<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class TempInfoCv extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_cvs';
    public $timestamps = true;
    protected $fillable = [
        'info_validacion_id',
        'temp_cv_datos_personales_id'
    ];

}
