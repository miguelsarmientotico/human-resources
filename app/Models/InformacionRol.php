<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InformacionRol extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'informacion_roles';
    public $timestamps = true;

    protected $fillable = [
        'codigo',
        'estado',
        'horas_semanales',
        'cargo_laboral_id',
        'tipo_categoria_id',
        'ubicacion_id',
        'observacion',
        'rol_informacion_documento_legajo_id',
    ];

    public function cargo_laboral(){
        return $this->belongsTo(CargoLaboral::class, 'cargo_laboral_id', 'id');
    }
    public function ubicacion(){
        return $this->belongsTo(Ubicacion::class);
    }
    public function rol_informacion_documento_legajo(){
        return $this->belongsTo(RolInformacionDocumentoLegajo::class);
    }
    //public function estudio(){
        //return $this->belongsTo(Estudio::class, 'estudio_id', 'id');
    //}
    //public function historial(){
        //return $this->belongsTo(Historial::class, 'historial_id', 'id');
    //}
    //public function categoria(){
        //return $this->belongsTo(TipoCategoria::class, 'tipo_categoria_id', 'id');
    //}
}
