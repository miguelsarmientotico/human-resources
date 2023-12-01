<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoContrato extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'tipo_contratos';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo_trabajador_id',
    ];
}
