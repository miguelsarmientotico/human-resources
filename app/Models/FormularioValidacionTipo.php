<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormularioValidacionTipo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'formulario_validacion_tipos';    
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];
}
