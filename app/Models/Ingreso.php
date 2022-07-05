<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ingreso extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'ingresos';
    public $timestamps = true;
    protected $fillable = [
        'id',
        'descripcion',
        'monto',
        'razon',
        'tipo_ingreso_id',
        'informacion_rol_id',
    ];

    public function tipo_ingreso(){
        return $this->belongsTo(TipoIngreso::class, 'tipo_ingreso_id', 'id');
    }

}
