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
        'id',
        'codigo',
        'estado',
        'persona_id',
        'tipo_trabajador_id',
        'condicion_trabajador_id',
        'categoria_trabajador_id',
        'tipo_puesto_laboral_id',
        'dependencia_id',
        'ubicacion_id',
        'ley_id',
        'path',
    ];

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
    public function tipo_trabajador(){
        return $this->belongsTo(TipoTrabajador::class, 'tipo_trabajador_id', 'id');
    }
    public function tipo_contrato(){
        return $this->belongsTo(TipoContrato::class, 'tipo_contrato_id', 'id');
    }
    public function contrato_detalles(){
        return $this->hasMany(ContratoDetalle::class, 'rol_informacion_documento_legajo_id');
    }
    public function condicion_trabajador(){
        return $this->belongsTo(CondicionTrabajador::class, 'condicion_trabajador_id', 'id');
    }
    public function categoria_trabajador(){
        return $this->belongsTo(CategoriaTrabajador::class, 'categoria_trabajador_id', 'id');
    }
    public function tipo_puesto_laboral(){
        return $this->belongsTo(TipoPuestoLaborale::class, 'tipo_puesto_laboral_id', 'id');
    }
    public function dependencia(){
        return $this->belongsTo(Dependencia::class, 'dependencia_id', 'id');
    }
    public function ubicacion(){
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id', 'id');
    }
    public function informacion_rol(){
        return $this->hasOne(InformacionRol::class);
    }
}
