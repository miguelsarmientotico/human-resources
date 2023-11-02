<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContratoDetalle extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'contrato_detalle';
    public $timestamps = true;

    protected $fillable = [
        'tipo_detalle_id',
        'detalle_id',
        'rol_informacion_documento_legajo_id',
    ];

    public function tipo_detalle(){
        return $this->belongsTo(TipoDetalle::class, 'tipo_detalle_id', 'id');
    }

    public function detalle(){
        return $this->belongsTo(Detalle::class, 'detalle_id', 'id');
    }
}
