<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoMedico extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_medicos';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'persona_id',
        'descripcion_examen',
        'fecha_examen',
        'fecha_inicio_descanso',
        'fecha_fin_descanso',
        'horas_descanso',        
        'documento_legajo_id',
    ];
}
