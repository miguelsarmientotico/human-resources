<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoTics extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'temp_info_tics';
    public $timestamps = true;

    protected $fillable = [
        'observaciones',
        'estado',
        'info_validacion_id',
        'documento_legajo_id',
        'persona_id',
        'temp_persona_id',
        'denominacion',
        'tipo_tics',
        'nivel_tics',
        'certificado',
        'centro_estudio_id',
        'pais_estudio_id',
        'creditos',
        'nro_horas',
        'fecha_inicio',
        'fecha_fin',
        'fecha_emision'
    ];

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajo_id', 'id');
    }
    public function centro_estudio()
    {
        return $this->belongsTo(Institucion::class, 'centro_estudio_id', 'id');
    }
    public function pais_estudio()
    {
        return $this->belongsTo(Ubigeo::class, 'pais_estudio_id', 'id');
    }
}
