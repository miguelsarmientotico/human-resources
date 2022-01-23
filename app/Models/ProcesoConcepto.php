<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcesoConcepto extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'proceso_fase_id',
        'concepto_id',
        'estado'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    public function procesoFase()
    {
        return $this->belongsTo(ProcesoFase::class);
    }

    public function concepto()
    {
        return $this->hasMany(Concepto::class);
    }
}