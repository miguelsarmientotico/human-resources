<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoIdiomas extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'info_idiomas';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'idioma_id',
        'es_principal',
        'nivel_conversacion',
        'nivel_escritura',
    ];
}
