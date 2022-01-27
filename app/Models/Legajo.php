<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Legajo extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'personas';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'codigo',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'nacionalidad',
        'sexo',
        'correo_insitucional',
        'correo_personal',
        'telefono',
        'celular',
        'estado_civil',
        'edad',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
