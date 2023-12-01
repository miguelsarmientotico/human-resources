<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UbicacionDependenciaHistoriale extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'ubicacion_dependencia_historiales';
    public $timestamps = true;

    protected $fillable = [
        'ubicacion_id',
        'dependencia_id',
        'rol_informacion_documento_legajo_id',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'es_principal',
        'es_actual'
    ];

    public function ubicacion(){
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id', 'id');
    }

    public function dependencia(){
        return $this->belongsTo(Dependencia::class, 'dependencia_id', 'id');
    }
}
