<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoNumero extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_numeros';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'info_validacion_id',
        'observaciones',
        'estado',
        'persona_id',
        'numero',
        'descripcion',
        'estado_numero',
        'temp_persona_id',
    ];
}
