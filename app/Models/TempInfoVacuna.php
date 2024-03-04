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
        'info_validacion_id',
        'observaciones',
        'estado',
        'tipo_vacuna_id',
        'persona_id',
        'fecha_vacuna',
        'numero_dosis',
        'fabricante_lote',
        'lugar_direccion',
        'temp_persona_id',
        'documento_legajo_id',
    ];

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajo_id', 'id');
    }
    public function tipo_vacuna(){
        return $this->belongsTo(TipoVacuna::class, 'tipo_vacuna_id', 'id');
    }
}
