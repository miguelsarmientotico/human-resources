<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estudios extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'estudios';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'grado_id',
        'institucion_id',
        'fecha_obtencion',
    ];
}
