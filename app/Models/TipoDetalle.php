<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoDetalle extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_detalles';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo_contrato_id',
    ];
}
