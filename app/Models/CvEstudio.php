<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvEstudio extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_datos_personales';
    public $timestamps = true;
    protected $fillable = [

    ];
}
