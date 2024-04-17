<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Error\Warning;

class Validacion extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'validaciones';
    public $timestamps = true;

    public $fillable = [
        'persona_id',
        'formulario_validacion_tipo_id',
        'tipo_estado',
    ];

    protected $append = ['observaciones', 'estado_validacion', 'estado_validacion_tipo'];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }

    public function formulario_validacion_tipo()
    {
        return $this->belongsTo(FormularioValidacionTipo::class, 'formulario_validacion_tipo_id', 'id');
    }

    public function estado_validaciones()
    {
        return $this->hasMany(EstadoValidacione::class);
    }
    public function getEstadoValidacionAttribute()
    {
        $estado_validacion = $this->estado_validaciones()->latest()->first();
        return $estado_validacion;
    }
    public function getEstadoValidacionTipoAttribute()
    {
        var_dump($this->estado_validaciones()->latest()->first());
        $estado_validacion_tipo = $this->estado_validaciones()->latest()->first()->tipo_estado;
        return $estado_validacion_tipo;
    }
    public function scopeFiltrarPorEstadoValidacionTipo($query, $valorEsperado)
    {
        return $query->whereRaw("estado_validacion_tipo= ?", [$valorEsperado]);
    }

    public function info_validaciones()
    {
        return $this->hasMany(InfoValidacion::class);
    }
    public function getObservacionesAttribute()
    {
        $formularios = null;
        if ($this->formulario_validacion_tipo_id === 1) {
            $formularios = [1, 2, 3, 4, 5, 6, 7, 8, 10, 20];
        } elseif ($this->formulario_validacion_tipo_id === 2) {
            $formularios = [11, 12, 13, 14, 15, 16, 17, 18, 19];
        }
        $info_validaciones = $this
            ->hasMany(InfoValidacion::class)
            ->whereIn('tipo_validacion_id', $formularios)
            ->where(function ($query) {
                $query->where('estado_id', 2)
                    ->orWhereNull('estado_id');
            })
            ->get();
        $info_validaciones->load('tipo_validacion');
        $observaciones = [];
        foreach ($info_validaciones as $info_validacion) {
            //if($info_validacion->observacion){
            $observaciones[] = '<b>' . strtoupper(str_replace('_', ' ', $info_validacion->tipo_validacion->nombre)) . '</b>';
            if ($info_validacion->observacion === null) {
                $observaciones[] = "Compruebe los documentos subidos e informacion";
            } else {
                $observaciones[] = $info_validacion->observacion;
            }
            //}
        }
        return $observaciones;
    }
}
