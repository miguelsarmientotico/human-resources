<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoIngreso extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_ingresos';
    public $timestamps = true;
    protected $fillable = [
        'descripcion',
        'variable',
        'monto',
    ];
    public function ley_ingreso(){
        return $this->belongsTo(LeyIngreso::class, 'ley_ingreso_id', 'id');
    }
}
