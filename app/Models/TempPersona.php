<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempPersona extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'temp_personas';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'info_validacion_id',
        'observaciones',
        'estado',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'nacionalidad',
        'fecha_nacimiento',
        'correo_institucional',
        'correo_principal',
        'grupo_sanguineo',
        'path',
        'sexo',
        'estado_civil',
        'resumen_ejecutivo'
    ];

    public function info_validacion()
    {
        return $this->belongsTo(InfoValidacion::class, 'info_validacion_id', 'id');
    }

    public function info_numeros()
    {
        return $this->hasMany(TempInfoNumero::class, 'persona_id', 'id');
    }
}
