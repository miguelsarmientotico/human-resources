<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoDiscapacidad extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_discapacidades';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'tipo_discapacidad_id',
        'documento_legajo_id',
        'persona_id',
        'temp_persona_id',
    ];

    public function tipo_discapacidad(){
        return $this->belongsTo(TipoDiscapacidad::class, 'tipo_discapacidad_id', 'id');
    }

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }
    
}
