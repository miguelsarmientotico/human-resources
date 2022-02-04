<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     * 
     */
    protected $table = 'atenciones';
    protected $fillable = [
        'id',
        'inscripcion_id',
        'operador_id',
        'fecha_ingresado',
        'fecha_asignado',
        'fecha_atendido',
        'estado',   // 1: INGRESO, 2: RECHAZADO, 3: ACEPTADO, 4: DERIVADO
        'razon',
        'indicador',    // F: modificar fotografia, D: modificar documentacion, A: ambos, O: otros
        'envio', // 1: se envio por correo, 0: no se concreto el envio
        'condicion' // True/false
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    /**
     * Documento de la universidad que lo inicia.
     */
    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    public function operador()
    {
        return $this->belongsTo(Operador::class);
    }
    
}
