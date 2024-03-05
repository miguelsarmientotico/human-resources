<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempInfoDireccion extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'temp_info_direcciones';
    public $timestamps = true;

    protected $fillable = [
        'info_validacion_id',
        'observaciones',
        'estado',
        'ubigeo_id',
        'direccion',
        'referencia',
        'tipo',
        'persona_id',
        'temp_persona_id',
        'pais'
    ];
    public function ubigeo_info(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_id', 'id');
    }
}
