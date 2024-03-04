<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoFamiliar extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_familiares';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'info_validacion_id',
        'observaciones',
        'estado',
        'titular_persona_id',
        'familiar_persona_id',
        'tipo_familiar_id',
        '$temp_persona_id',
        'trabajador_unsa',
        'relacion_trabajador',
        'documento_legajo_id'
    ];

    public function titular_persona(){
        return $this->belongsTo(TempPersona::class, 'titular_persona_id', 'id');
    }
    public function familiar_persona(){
        return $this->belongsTo(TempPersona::class, 'familiar_persona_id', 'id');
    }
    public function tipo_familia(){
        return $this->belongsTo(TipoFamilia::class, 'tipo_familiar_id', 'id');
    }
    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }
}
