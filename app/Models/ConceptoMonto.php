<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConceptoMonto extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'concepto_montos';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'proceso_id',
        'tipo_postulante',
        'tipo_colegio',
        'concepto_id',
        'monto',
        'estado',
        'codigo_caja',
        'concepto_caja_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    public function procesoFases()
    {
        return $this->hasMany(ProcesoFase::class);
    }

    public function proceso()
    {
        return $this->belongsTo(Proceso::class);
    }
    public function concepto()
    {
        return $this->belongsTo(Concepto::class);
    }
    public function concepto_caja()
    {
        return $this->belongsTo(ConceptoCaja::class);
    }
    public function tipo_extraordinario()
    {
        return $this->belongsTo(TipoExtraordinario::class,'tipo_postulante','id');
    }
}
