<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempDocumentoIdentidad extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_documento_identidades';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'tipo_documento_id',
        'documento_legajo_id',
        'numero_documento',
        'servicio_militar',
        'arma_militar',
        'clase_militar',
        'grado_militar',
        'persona_id',
        'fecha_vencimiento' ,
        'es_principal',
        'categoria_licencia',
        'temp_persona_id',
    ];

    public function tipo_documento(){
        return $this->belongsTo(TipoDocumento::class, 'tipo_documento_id', 'id');
    }

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
}
