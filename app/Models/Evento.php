<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evento extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'eventos';
    public $timestamps = true;

    protected $fillable = [
        'tipo_evento_id',
        'fecha_inicio',
        'fecha_fin',
        'informacion_rol_id',
        'documento_legajo_id',
    ];

    public function tipo_evento(){
        return $this->belongsTo(TipoEvento::class, 'tipo_evento_id', 'id');
    }

    public function informacion_rol(){
        return $this->belongsTo(InformacionRol::class, 'informacion_rol_id', 'id');
    }

    public function documento_legajo(){
        return $this->belongsTo(DocumentoLegajo::class, 'documento_legajo_id', 'id');
    }
}
