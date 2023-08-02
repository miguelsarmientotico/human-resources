<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GradoEstudios extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'grado_estudios';
    public $timestamps = true;

    protected $fillable = [
      'grado_id',
      'escuela_grado',
      'institucion_id',
      'fecha_obtencion',
      'validado_sunedu' ,
      'documento_legajo_id',
      'persona_id',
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
