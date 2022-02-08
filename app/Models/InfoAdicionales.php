<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoDirecciones extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'info_direcciones';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'ubigeo_id',
        'pais_nacimiento',
        'fecha_nacimiento',
        'pais_domicilio',
        'direccion_domicilio',
        'referencia_domicilio',
        'referencia_ubicacion',
    ];
}
