<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoDireccione extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_direcciones';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'ubigeo_id',
        'direccion',
        'referencia',
        'tipo',
        'persona_id',
        'info_validacion_id',
        'observaciones',
        'estado',
    ];
}
