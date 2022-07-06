<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatrimonioConcepto extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'patrimonio_conceptos';
    public $timestamps = true;
    
    protected $fillable = [
        'id',
        'descripcion',
        'monto',
        'razon',
        'tipo_movimiento_id',
        'documento_patrimonio_concepto_id',        
    ];
}
