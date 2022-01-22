<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recibo extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nro_resolucion',
        'monto_calculado',
        'monto_pagado',
        'fecha_pagado',
        'cajero',
        'inscripcion_id',
        'proceso_concepto_id',  // para que sirve esto?
        'descuento',
        'tipo_pag',
        'monto_total',
        'cargado'
    ];

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    public function procesoConcepto()
    {
        return $this->belongsTo(ProcesoConcepto::class);
    }
    public function recibo_conceptos()
    {
        return $this->hasMany(ReciboConcepto::class);
    }
}
