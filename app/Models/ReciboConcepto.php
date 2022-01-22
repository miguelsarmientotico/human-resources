<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ReciboConcepto extends Model 
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $primaryKey = ['recibo_id','concepto_monto_id'];
    public $incrementing = false;

    protected $fillable = [
        'recibo_id',
        'concepto_monto_id',
        'monto_actual',
        'descuento',
        'monto_descontado',
        'created_at'
    ];

    public function recibo()
    {
        return $this->belongsTo(Recibo::class);
    }

    public function concepto_monto()
    {
        return $this->belongsTo(ConceptoMonto::class);
    }

    protected function setKeysForSaveQuery($query)
    {
        return $query->where('recibo_id', $this->getAttribute('recibo_id'))
            ->where('concepto_monto_id', $this->getAttribute('concepto_monto_id'));
    }
}
