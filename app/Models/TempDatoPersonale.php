<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempDatoPersonale extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_dato_personales';
    public $timestamps = true;

    protected $fillable = [
        'validacion_id',
        'observaciones',
        'estado',
        'tipo_validacion_id',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
    ];
}
