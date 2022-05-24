<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoVacuna extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_vacunas';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion',
        'observaciones',
        'estado',
        'tipo_vacuna_id',
        'persona_id',
        'documento_legajo_id',
        'fecha_vacuna',
        'numero_dosis',
        'fabricante_lote',
        'lugar_direccion',
    ];
}
