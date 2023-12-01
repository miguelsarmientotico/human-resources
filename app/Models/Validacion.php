<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Validacion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'validaciones';
    public $timestamps = true;

    protected $fillable = [
        'persona_id',
        'estado_validacion_id',
    ];

    protected $append = [ 'observaciones' ];

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }

    public function estado_validacion(){
        return $this->belongsTo(EstadoValidacione::class, 'estado_validacion_id', 'id');
    }

    public function info_validaciones(){
        return $this->hasMany(InfoValidacion::class);
    }
    public function getObservacionesAttribute(){
        $info_validaciones = $this
            ->hasMany(InfoValidacion::class)
            ->where(function ($query) {
                $query->where('estado_id', 2)
                    ->orWhereNull('estado_id');
            })
            ->get();
        $info_validaciones->load('tipo_validacion');
        $observaciones = [];
        foreach ($info_validaciones as $info_validacion) {
            //if($info_validacion->observacion){
                $observaciones[] = '<b>'.strtoupper(str_replace('_', ' ', $info_validacion->tipo_validacion->nombre)).'</b>';
                if($info_validacion->observacion === null){
                    $observaciones[] = "Compruebe los documentos subidos e informacion";
                }
                else{
                    $observaciones[] = $info_validacion->observacion;
                }
            //}
        }
        return $observaciones;
    }
}
