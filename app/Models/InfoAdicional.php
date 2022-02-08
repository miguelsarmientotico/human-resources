<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InfoAdicional extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'info_adicionales';
    public $timestamps = true;

    protected $fillable = [
        'ubigeo_id',
        'pais_nacimiento',
        'fecha_nacimiento',
        'pais_domicilio',
        'direccion_domicilio',
        'referencia_domicilio',
        'referencia_ubicacion',
    ];

    public function ubigeo(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_id', 'id');
    }
}
