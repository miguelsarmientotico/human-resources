<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempCvExpPublicacion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_cv_exp_publicaciones';
    public $timestamps = true;
    protected $fillable = [
        'temp_info_cv_id',
        'titulo',
        'co_autores',
        'DOI_URL',
        'tipo_publicacion',
        'fecha',
        'archivo_id',
    ];
}
