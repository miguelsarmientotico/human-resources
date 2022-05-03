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
        'observacion',
        'rol_informacion_documento_legajo_id',
        'ley_ingreso_id',
    ];

    public function rol_informacion_documento_legajo(){
        return $this->belongsTo(RolInformacionDocumentoLegajo::class);
    }

    public function ley_ingreso(){
        return $this->belongsTo(LeyIngreso::class, 'ley_ingreso_id', 'id');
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
