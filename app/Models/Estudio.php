<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estudio extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'estudios';
    public $timestamps = true;

    protected $fillable = [
      'grado_id',
      'descripcion_grado',
      'institucion_id',
      'fecha_obtencion',
      'validado_sunedu' ,
      'documento_legajo_id',
      'persona_id',
    ];

    public function grado(){
        return $this->belongsTo(Grado::class, 'grado_id', 'id');
    }
    public function institucion(){
        return $this->belongsTo(Institucion::class, 'institucion_id', 'id');
    }
}
