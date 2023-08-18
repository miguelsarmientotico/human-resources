<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempGradoEstudio extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_grado_estudios';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'grado_academicos_id',
        'grado_id',
        'persona_id',
        'escuela_grado',
        'institucion_id',
        'fecha_obtencion',
        'validado_sunedu',
        'documento_legajo_id',
        'temp_persona_id',
    ];
    public function grado(){
        return $this->belongsTo(GradoAcademico::class, 'grado_id', 'id');
    }
    
    public function institucion(){
        return $this->belongsTo(Institucion::class, 'institucion_id', 'id');
    }

    public function documento_legajo()
    {
        return $this->belongsTo(DocumentoLegajo::class);
    }
}
