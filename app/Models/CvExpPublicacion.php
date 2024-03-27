<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CvExpPublicacion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'cv_exp_publicaciones';
    public $timestamps = true;
    protected $fillable = [
        'titulo',
        'co_autores',
        'DOI_URL',
        'tipo_publicacion',
        'fecha',
        'archivo_id',
        'persona_id',
    ];
}
