<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CambioCarrera extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'inscripcion_id',
        'nues_anterior',
        'espe_anterior',
        'inst_anterior',
        'nues_nueva',
        'espe_nueva',
        'inst_nuevo',
        'recibo_id',
        'fecha_cambio',
        'operador_id',
        'estado'
    ];

    /**
     * Inscripcion que solicita el cambio
     */
    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class);
    }

    /**
     * Operador que realiza el cambio
     */
    public function operador()
    {
        return $this->belongsTo(Operador::class);
    }
}
