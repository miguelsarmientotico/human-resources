<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempDocumentoIdentidade extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp`_documento_identidades';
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
        'fecha_vencimiento',
        'es_principal',
        'categoria_licencia',

    ];
}
