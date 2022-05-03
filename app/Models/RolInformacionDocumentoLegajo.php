<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RolInformacionDocumentoLegajo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'rol_informacion_documento_legajos';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'rol_id',
        'tipo_trabajador_id',
        'condicion_trabajador_id',
        'categoría_trabajador_id',
        'dependencia_id',
        'ubicacion_id',
        'path',
    ];

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
    public function rol(){
        return $this->belongsTo(Rol::class, 'rol_id', 'id');
    }
    public function tipo_trabajador(){
        return $this->belongsTo(TipoTrabajador::class, 'tipo_trabajador_id', 'id');
    }
    public function condicion_trabajador(){
        return $this->belongsTo(CondicionTrabajador::class, 'condicion_trabajador_id', 'id');
    }
    public function categoria_trabajador(){
        return $this->belongsTo(CategoriaTrabajador::class, 'categoría_trabajador_id', 'id');
    }
    public function dependencia(){
        return $this->belongsTo(Dependencia::class, 'dependencia_id', 'id');
    }
    public function ubicacion(){
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id', 'id');
    }
    //public function informacion_rol(){
        //return $this->hasOne(InformacionRol::class);
    //}
}
